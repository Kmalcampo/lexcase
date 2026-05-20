<?php
namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\Hearing;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isClient()) {
            return redirect()->route('cases.index');
        }

        if ($user->isAdmin()) {
            $total   = LegalCase::count();
            $active  = LegalCase::where('status', 'Active')->count();
            $pending = LegalCase::where('status', 'Pending')->count();
            $closed  = LegalCase::where('status', 'Closed')->count();

            $recentCases      = LegalCase::with('assignedTo')->latest()->take(5)->get();
            $upcomingHearings = Hearing::with('legalCase')
                                       ->where('scheduled_at', '>=', now())
                                       ->where('status', 'Scheduled')
                                       ->orderBy('scheduled_at')
                                       ->take(5)->get();
        } else {
            // Attorney sees only their assigned cases
            $total   = LegalCase::where('assigned_to', $user->id)->count();
            $active  = LegalCase::where('assigned_to', $user->id)->where('status', 'Active')->count();
            $pending = LegalCase::where('assigned_to', $user->id)->where('status', 'Pending')->count();
            $closed  = LegalCase::where('assigned_to', $user->id)->where('status', 'Closed')->count();

            $recentCases      = LegalCase::with('assignedTo')
                                         ->where('assigned_to', $user->id)
                                         ->latest()->take(5)->get();
            $upcomingHearings = Hearing::with('legalCase')
                                       ->whereHas('legalCase', fn($q) => $q->where('assigned_to', $user->id))
                                       ->where('scheduled_at', '>=', now())
                                       ->where('status', 'Scheduled')
                                       ->orderBy('scheduled_at')
                                       ->take(5)->get();
        }

        return view('dashboard', compact(
            'total', 'active', 'pending', 'closed',
            'recentCases', 'upcomingHearings'
        ));
    }
}