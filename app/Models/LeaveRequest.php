<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\UserRole;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'status',
        'type',
        'reason',
        'manager_approved',
        'hr_approved',
        'rejected_by_id',
        'rejected_by_name',
        'rejection_reason',
    ];

    protected $cast = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function scopeFromTeamOf($query, User $user){
        return $query->whereHas('user', function($q) use ($user) {
            $q->whereNotNull('team_id')
              ->where('team_id', $user->team_id)
              ->where('role', [UserRole::Worker->value, UserRole::Manager->value]);
        });
    }

    public function scopeFilter($query, $filters)
    {
        return $query
            ->when($filters['employee'] ?? false, fn($q, $id) => 
                $q->where('user_id', $id)
            )
            ->when($filters['range'] ?? false, function ($q, $range) {
                if ($range === 'today') {
                    $q->whereDate('updated_at', today());
                } elseif ($range === 'yesterday') {
                    $q->whereDate('updated_at', today()->subDay());
                } elseif ($range === 'week') {
                    $q->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($range === 'month') {
                    $q->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()]);
                } elseif ($range === 'year') {
                    $q->whereBetween('updated_at', [now()->startOfYear(), now()->endOfYear()]);
                }
            });
    }

    public function scopeFilterByStartDate($query, $filters)
    {
        return $query
            ->when($filters['employee'] ?? false, fn($q, $id) => 
                $q->where('user_id', $id)
            )
            ->when($filters['range'] ?? false, function ($q, $range) {
                if ($range === 'today') {
                    $q->whereDate('start_date', today());
                } elseif ($range === 'week') {
                    $q->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($range === 'month') {
                    $q->whereBetween('start', [now()->startOfMonth(), now()->endOfMonth()]);
                } elseif ($range === 'year') {
                    $q->whereBetween('start_date', [now()->startOfYear(), now()->endOfYear()]);
                }
            });
    }


}
