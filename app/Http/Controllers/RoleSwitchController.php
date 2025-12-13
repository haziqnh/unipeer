<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'role' => 'required|string|in:learner,tutor,admin',
        ]);

        $role = $request->input('role');

        // Check if the user has the requested role
        $user = Auth::user();

        if (!$user->hasRole($role)) {
            return redirect()->back()->withErrors(['role' => 'You do not have the selected role.']);
        }

        // Set the active role in session
        session(['active_role' => $role]);

        return redirect()->route($role . '.dashboard');
    }
}
