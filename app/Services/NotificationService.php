<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Str;

class NotificationService
{
    /**
     * Create and send a notification to multiple users
     */
    public function sendToUsers($title, $body, $type = null, $data = [], $userIds = [])
    {
        // Create the notification
        $notification = Notification::create([
            'id' => (string) Str::uuid(),
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => $data,
        ]);

        // Attach recipients
        if (!empty($userIds)) {
            $notification->recipients()->attach($userIds);
        }

        return $notification;
    }
}