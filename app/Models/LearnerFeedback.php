<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * @mixin IdeHelperLearnerFeedback
 */
class LearnerFeedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tutorsName',
        'rating',
        'comments',
    ];

    public $timestamps = false;
}
