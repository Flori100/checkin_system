<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\UserRole;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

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
        'name',
        'email',
        'role',
        'google_id',
        'avatar',
        'hd',
        'team_id',
        'ip_address',
        'leave_days_current',
        'leave_days_previous',
        'last_login'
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

    public function checkIsHr(){
        return $this->role === UserRole::HR->value;
    }

    public function checkIsWorker(){
        return $this->role === UserRole::Worker->value;
    }

    public function checkIsManager(){
        return $this->role === UserRole::Manager->value;
    }

    public function checkIsAdmin(){
        return $this->role === UserRole::Admin->value;
    }

    public function team(){
        return $this->belongsTo(Team::class);
    }

    public function checkins(){
        return $this->hasMany(Checkin::class);
    }

    public function leaveRequests(){
        return $this->hasMany(LeaveRequest::class);
    }

    public function tasks(){
        return $this->hasMany(Task::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function scopeNotCheckedForToday(Builder $query)
    {
        $checkedUsers = Checkin::whereDate('created_at', Carbon::today())->pluck('user_id');
        return $query->whereNotIn('id', $checkedUsers)->select('name', 'email', 'last_login');
    }
}
