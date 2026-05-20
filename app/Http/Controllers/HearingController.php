<?php
namespace App\Http\Controllers;

use App\Models\Hearing;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HearingController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $query = Hearing::with(['legalCase', 'creator'])
            ->whereMonth('scheduled_at', $month)
            ->whereYear('scheduled_at', $year);

        if ($user->isAttorney()) {
            $query->whereHas('legalCase', fn($q) => $q->where('assigned_to', $user->id));
        } elseif ($user->isClient()) {
            $query->whereHas('legalCase', fn($q) => $q->where('client_user_id', $user->id));
        }

        $hearings = $query->orderBy('scheduled_at')->get();

        $hearingsByDate = $hearings->groupBy(function($h) {
            return \Carbon\Carbon::parse($h->scheduled_at)->format('Y-m-d');
        });

        $firstDayOfWeek = \Carbon\Carbon::createFromDate($year, $month, 1)->dayOfWeek;
        $daysInMonth    = \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $monthName      = \Carbon\Carbon::createFromDate($year, $month, 1)->format('F');

        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear  = $month == 1 ? $year - 1 : $year;
        $nextMonth = $month == 12 ? 1 : $month + 1;
        $nextYear  = $month == 12 ? $year + 1 : $year;

        return view('hearings.index', compact(
            'hearings', 'hearingsByDate',
            'month', 'year', 'monthName',
            'firstDayOfWeek', 'daysInMonth',
            'prevMonth', 'prevYear',
            'nextMonth', 'nextYear'
        ));
    }

    public function create()
    {
        $this->authorizeAdminOrAttorney();
        $user = Auth::user();

        // Attorney only sees their assigned cases
        if ($user->isAttorney()) {
            $cases = LegalCase::where('assigned_to', $user->id)->orderBy('title')->get();
        } else {
            $cases = LegalCase::orderBy('title')->get();
        }

        return view('hearings.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrAttorney();
        $user = Auth::user();

        $validated = $request->validate([
            'case_id'      => 'required|exists:cases,id',
            'title'        => 'required|string|max:255',
            'location'     => 'nullable|string|max:255',
            'scheduled_at' => 'required|date',
            'status'       => 'required|in:Scheduled,Completed,Cancelled',
            'notes'        => 'nullable|string',
        ]);

        // Make sure attorney can only add hearings to their own cases
        if ($user->isAttorney()) {
            $case = LegalCase::where('id', $validated['case_id'])
                             ->where('assigned_to', $user->id)
                             ->first();
            if (!$case) abort(403, 'You can only add hearings to your assigned cases.');
        }

        $validated['created_by'] = Auth::id();
        Hearing::create($validated);

        return redirect()->route('hearings.index')->with('success', 'Hearing added.');
    }

    public function edit(Hearing $hearing)
    {
        $this->authorizeAdminOrAttorney();
        $user = Auth::user();

        // Attorney can only edit hearings for their assigned cases
        if ($user->isAttorney() && $hearing->legalCase->assigned_to !== $user->id) {
            abort(403);
        }

        if ($user->isAttorney()) {
            $cases = LegalCase::where('assigned_to', $user->id)->orderBy('title')->get();
        } else {
            $cases = LegalCase::orderBy('title')->get();
        }

        return view('hearings.edit', compact('hearing', 'cases'));
    }

    public function update(Request $request, Hearing $hearing)
    {
        $this->authorizeAdminOrAttorney();
        $user = Auth::user();

        if ($user->isAttorney() && $hearing->legalCase->assigned_to !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'case_id'      => 'required|exists:cases,id',
            'title'        => 'required|string|max:255',
            'location'     => 'nullable|string|max:255',
            'scheduled_at' => 'required|date',
            'status'       => 'required|in:Scheduled,Completed,Cancelled',
            'notes'        => 'nullable|string',
        ]);

        $hearing->update($validated);
        return redirect()->route('hearings.index')->with('success', 'Hearing updated.');
    }

    public function destroy(Hearing $hearing)
    {
        $this->authorizeAdminOrAttorney();
        $user = Auth::user();

        if ($user->isAttorney() && $hearing->legalCase->assigned_to !== $user->id) {
            abort(403);
        }

        $hearing->delete();
        return redirect()->route('hearings.index')->with('success', 'Hearing deleted.');
    }

    private function authorizeAdminOrAttorney()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isAttorney()) abort(403);
    }
}