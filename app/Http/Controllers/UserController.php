<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $users = User::with('role')->latest()->get();
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $request->validate(['role_id' => 'required|exists:roles,id']);
        $user->update(['role_id' => $request->role_id]);
        return redirect()->route('users.index')->with('success', 'Role updated.');
    }
}