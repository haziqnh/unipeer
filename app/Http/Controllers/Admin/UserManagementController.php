<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['profile', 'roles']);

        //  Search by full name OR email
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->search . '%')
                    ->orWhereHas('profile', function ($q2) use ($request) {
                        $q2->where('full_name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        //  Filter by role
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }
    public function show(User $user)
    {
        $user->load(['profile', 'roles']);
        return view('admin.users.show', compact('user'));
    }
    public function updateRoles(Request $request, User $user)
    {
        $request->validate([
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        // Prevent admin from removing their own admin role
        if (Auth::id() === $user->id && $request->roles) {
            $adminRole = Role::where('name', 'admin')->first();

            if ($adminRole && ! in_array($adminRole->id, $request->roles)) {
                return back()->with('error', 'You cannot remove your own admin role.');
            }
        }

        // Sync roles (assign + remove)
        $user->roles()->sync($request->roles ?? []);

        return back()->with('success', 'Roles updated successfully.');
    }
    public function deactivate(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $user->accountStatus()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'status' => 'deactivated',
                'reason' => $request->reason,
                'deactivated_at' => now(),
                'action_by' => Auth::id(),
            ]
        );

        return back()->with('success', 'User account deactivated.');
    }
    public function reactivate(User $user)
    {
        $user->accountStatus()->update([
            'status' => 'active',
            'reactivated_at' => now(),
            'reason' => null,
            'action_by' => Auth::id(),
        ]);

        return back()->with('success', 'User account reactivated.');
    }
}
