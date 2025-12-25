<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAccountStatus extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'reason',
        'deactivated_at',
        'reactivated_at',
        'action_by',
    ];

    protected $casts = [
        'deactivated_at' => 'datetime',
        'reactivated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actionBy()
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
