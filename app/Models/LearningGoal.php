<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningGoal extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'goal_title',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
