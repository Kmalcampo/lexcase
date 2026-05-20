<?php
namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = LegalCase::with(['creator', 'assignedTo', 'clientUser']);

        if ($user->isClient()) {
            $query->where('client_user_id', $user->id);
        } elseif ($user->isAttorney()) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('client_name', 'like', '%'.$request->search.'%')
                  ->orWhere('case_number', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($user->isClient()) {
            $allCases      = $query->latest()->get();
            $activeCases   = $allCases->whereIn('status', ['Active', 'Pending']);
            $archivedCases = $allCases->where('status', 'Closed');
            return view('cases.index', compact('activeCases', 'archivedCases'))
                ->with('isClient', true);
        }

        // Group by client_name for attorney view
        if ($user->isAttorney()) {
            $cases = $query->latest()->get();
            $groupedCases = $cases->groupBy('client_name');
            return view('cases.index', compact('cases', 'groupedCases'))
                ->with('isClient', false)
                ->with('isAttorney', true);
        }

        $cases = $query->latest()->get();
        return view('cases.index', compact('cases'))
            ->with('isClient', false)
            ->with('isAttorney', false);
    }

    public function create()
    {
        $this->authorizeAdminOrAttorney();
        $attorneys = User::with('role')
                        ->whereHas('role', fn($q) => $q->where('name', 'attorney'))
                        ->orderBy('name')->get();
        $clients   = User::with('role')
                        ->whereHas('role', fn($q) => $q->where('name', 'client'))
                        ->orderBy('name')->get();
        return view('cases.create', compact('attorneys', 'clients'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrAttorney();

        $validated = $request->validate([
            'case_number'       => 'required|string|unique:cases,case_number|max:50',
            'title'             => 'required|string|max:255',
            'client_name'       => 'required|string|max:255',
            'client_phone'      => 'nullable|string|digits:11',
            'client_address'    => 'nullable|string|max:255',
            'client_user_id'    => 'nullable|exists:users,id',
            'type'              => 'required|in:Civil,Criminal,Corporate,Labor,Probate,Administrative',
            'status'            => 'required|in:Active,Pending,Closed',
            'assigned_to'       => 'nullable|exists:users,id',
            'notes'             => 'nullable|string',
            'case_file'         => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $validated['created_by'] = Auth::id();

        // Attorney can only assign cases to themselves
        if (Auth::user()->isAttorney()) {
            $validated['assigned_to'] = Auth::id();
        }

        if ($request->hasFile('case_file')) {
            $file     = $request->file('case_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('case_files', $fileName, 'public');
            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
        }

        unset($validated['case_file']);
        LegalCase::create($validated);

        return redirect()->route('cases.index')
            ->with('success', 'Case added successfully.');
    }

    public function show(LegalCase $case)
    {
        $this->authorizeAccess($case);
        $case->load(['creator', 'assignedTo', 'clientUser', 'hearings']);
        return view('cases.show', compact('case'));
    }

    public function edit(LegalCase $case)
    {
        $this->authorizeAccess($case);
        $attorneys = User::with('role')
                        ->whereHas('role', fn($q) => $q->where('name', 'attorney'))
                        ->orderBy('name')->get();
        $clients   = User::with('role')
                        ->whereHas('role', fn($q) => $q->where('name', 'client'))
                        ->orderBy('name')->get();
        return view('cases.edit', compact('case', 'attorneys', 'clients'));
    }

    public function update(Request $request, LegalCase $case)
    {
        $this->authorizeAccess($case);
        $user = Auth::user();

        // Attorney can only update status
        if ($user->isAttorney()) {
            $request->validate([
                'status' => 'required|in:Active,Pending,Closed',
            ]);
            $case->update(['status' => $request->status]);
            return redirect()->route('cases.index')
                ->with('success', 'Case status updated.');
        }

        // Admin can update everything
        $validated = $request->validate([
            'case_number'       => 'required|string|max:50|unique:cases,case_number,'.$case->id,
            'title'             => 'required|string|max:255',
            'client_name'       => 'required|string|max:255',
            'client_phone'      => 'nullable|string|digits:11',
            'client_address'    => 'nullable|string|max:255',
            'client_user_id'    => 'nullable|exists:users,id',
            'type'              => 'required|in:Civil,Criminal,Corporate,Labor,Probate,Administrative',
            'status'            => 'required|in:Active,Pending,Closed',
            'assigned_to'       => 'nullable|exists:users,id',
            'notes'             => 'nullable|string',
            'case_file'         => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('case_file')) {
            if ($case->file_path) {
                Storage::disk('public')->delete($case->file_path);
            }
            $file     = $request->file('case_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('case_files', $fileName, 'public');
            $validated['file_path'] = $filePath;
            $validated['file_name'] = $file->getClientOriginalName();
        }

        unset($validated['case_file']);
        $case->update($validated);

        return redirect()->route('cases.index')
            ->with('success', 'Case updated.');
    }

    public function destroy(LegalCase $case)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        if ($case->file_path) {
            Storage::disk('public')->delete($case->file_path);
        }
        $case->delete();
        return redirect()->route('cases.index')
            ->with('success', 'Case deleted.');
    }

    public function downloadFile(LegalCase $case)
    {
        if (!$case->file_path || !Storage::disk('public')->exists($case->file_path)) {
            abort(404, 'File not found.');
        }
        return Storage::disk('public')->download($case->file_path, $case->file_name);
    }

    public function deleteFile(LegalCase $case)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        if ($case->file_path) {
            Storage::disk('public')->delete($case->file_path);
            $case->update(['file_path' => null, 'file_name' => null]);
        }
        return redirect()->route('cases.show', $case)
            ->with('success', 'File removed.');
    }

    private function authorizeAdminOrAttorney()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isAttorney()) abort(403);
    }

    private function authorizeAccess(LegalCase $case)
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;
        if ($user->isClient() && $case->client_user_id === $user->id) return;
        if ($user->isAttorney() && $case->assigned_to === $user->id) return;
        abort(403);
    }
}