<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($role)
    {
        return $this->roles->contains('name', $role);
    }

    public function hasAnyRole($roles)
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    public function learningGoals()
    {
        return $this->hasMany(LearningGoal::class);
    }

    // Notifications belonging to the user
    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'notification_user')
            ->withPivot('read_at')
            ->withTimestamps()
            ->using(\App\Models\NotificationUser::class);
    }

    // unread notifications
    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('notification_user.read_at');
    }

    //read notifications
    public function readNotifications()
    {
        return $this->notifications()->whereNotNull('notification_user.read_at');
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function accountStatus()
    {
        return $this->hasOne(UserAccountStatus::class);
    }

    public function tutorSubjects()
    {
        return $this->belongsToMany(
            \App\Models\Subject::class,
            'tutor_subjects',
            'user_id',
            'subject_id'
        );
    }

    public function tutoringRequests()
    {
        return $this->hasMany(TutoringRequest::class, 'learner_id');
    }

    public function tutoringMatches()
    {
        return $this->hasMany(TutoringMatch::class, 'tutor_id');
    }

    public function availabilities()
    {
        return $this->hasMany(TutorAvailability::class, 'tutor_id');
    }

    public function linkedAccounts()
    {
        return $this->hasMany(LinkedAccount::class);
    }

    public function googleAccount()
    {
        return $this->hasOne(LinkedAccount::class)->where('provider', 'google');
    }
}
