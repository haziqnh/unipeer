<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class NotificationUser extends Pivot
{
    protected $table = 'notification_user';

    protected $fillable = [
        'notification_id',
        'user_id',
        'read_at',
    ];

    protected $dates = [
        'read_at',
    ];

    public $timestamps = true;

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }
}
