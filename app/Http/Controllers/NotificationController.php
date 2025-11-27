<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $user = Auth::user();

        $user->notifications()
            ->wherePivot('read_at', null)
            ->updateExistingPivot($id, [
                'read_at' => now()
            ]);

        return back();
    }

    public function markAllAsRead()
    {
        $user = Auth::user();

        $user->notifications()
            ->wherePivotNull('read_at')
            ->update(['notification_user.read_at' => now()]);

        return back();
    }
}
