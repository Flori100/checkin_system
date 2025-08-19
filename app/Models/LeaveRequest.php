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
            ->when($filters['name'] ?? false, function($q, $id){
                $id = User::where('name', 'like', '%' . request('name') . '%')->value('id');
                $q->where('user_id', $id);
            })
            ->when($filters['range'] ?? false, function ($q, $range) {
                if ($range === 'today') {
                    $q->whereDate('created_at', today());
                } elseif ($range === 'week') {
                    $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($range === 'month') {
                    $q->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                } elseif ($range === 'year') {
                    $q->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()]);
                }
            });
    }


}
