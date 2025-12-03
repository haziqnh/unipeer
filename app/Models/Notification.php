<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Notification extends Model
{
    use HasUuids;
    
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'title',
        'body',
        'type',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    // A notification can be sent to many users
    public function recipients()
    {
        return $this->belongsToMany(User::class, 'notification_user')
                    ->withPivot('read_at')
                    ->withTimestamps();
    }

    public function getIconDataAttribute()
    {
        return [
            'tutor_application' => [
                'icon'  => 'person_add',
                'color' => 'text-primary',
            ],
            'tutor_application_approved' => [
                'icon'  => 'check_box',
                'color' => 'text-success',
            ],
            'tutor_application_rejected' => [
                'icon'  => 'cancel',
                'color' => 'text-danger',
            ],
            'session_approved' => [
                'icon'  => 'check_circle',
                'color' => 'text-success',
            ],
            'session_cancelled' => [
                'icon'  => 'cancel',
                'color' => 'text-danger',
            ],
            'new_feedback' => [
                'icon'  => 'chat',
                'color' => 'text-info',
            ],
            'system_alert' => [
                'icon'  => 'priority_high',
                'color' => 'text-warning',
            ],
        ][$this->type] ?? [
            'icon'  => 'notifications',
            'color' => 'text-primary',
        ];
    }
}
