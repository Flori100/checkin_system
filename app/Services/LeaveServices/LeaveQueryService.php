<?php


namespace App\Services\LeaveServices;

use App\LeaveStatus;
use App\Models\LeaveRequest;
use App\Models\User;
use App\UserRole;

class LeaveQueryService{
    public function getManagerLeaves(User $user): array{
        $pending = LeaveRequest::where('manager_approved', false)
            ->where('status', LeaveStatus::Pending->value)
            ->whereHas('user', function($query) use ($user){
                $query->whereNotNull('team_id')
                ->where('team_id', $user->team_id);
                $query->where('role', UserRole::Worker->value);
            })->get();
        
        $approved = LeaveRequest::where('manager_approved', true)
            ->where('status', LeaveStatus::Pending->value)
            ->orWHere('status', LeaveStatus::Approved->value)
            ->whereHas('user', function($query) use ($user){
                $query->whereNotNull('team_id')
                ->where('team_id', $user->team_id);
            })->get();

        $rejected = LeaveRequest::where('status', LeaveStatus::Rejected->value)
            ->whereHas('user', function($query) use ($user){
                $query->whereNotNull('team_id')
                ->where('team_id', $user->team_id);
            })->get();

        return compact('pending', 'approved', 'rejected');
    }

    public function getHrLeaves(): array{
        $pending = LeaveRequest::where('hr_approved', false)
            ->where('status', LeaveStatus::Pending->value)
            ->whereHas('user', fn($q) => 
                $q->where('role', '!=', UserRole::HR->value))
            ->get();

        $approved = LeaveRequest::where('hr_approved', true)
            ->where(function ($q) {
                $q->where('status', LeaveStatus::Approved->value)
                ->orWhere('status', LeaveStatus::Pending->value);
            })
            ->whereHas('user', fn($q) =>
                $q->where('role', '!=', UserRole::HR->value))
            ->get();
            
        $rejected = LeaveRequest::where('hr_approved', false)
            ->where('status', LeaveStatus::Rejected->value)
            ->whereHas('user', fn($q) => 
                $q->where('role', '!=', UserRole::HR->value))
            ->get();

            return compact('pending', 'approved', 'rejected');
    }
}
