<?php


namespace App\Services\LeaveServices;

use App\LeaveStatus;
use App\Models\LeaveRequest;
use App\Models\User;
use App\UserRole;

class LeaveQueryService{
    public function getManagerLeaves(User $user): array{

        $pending = LeaveRequest::fromTeamOf($user)
            ->where('manager_approved', false)
            ->where('status', LeaveStatus::Pending->value)
            ->filter(request()->only(['range', 'name']))
            ->get();
        
        $approved = LeaveRequest::fromTeamOf($user)
            ->where('manager_approved', true)
            ->where(function ($q) {
                $q->where('status', LeaveStatus::Pending->value)
                ->orWhere('status', LeaveStatus::Approved->value);
            })
            ->filter(request()->only(['range', 'name']))
            ->get();

        $rejected = LeaveRequest::fromTeamOf($user)
            ->where('status', LeaveStatus::Rejected->value)
            ->filter(request()->only(['range', 'name']))
            ->get();

        return compact('pending', 'approved', 'rejected');
    }

    public function getHrLeaves(): array{

        $pending = LeaveRequest::where('hr_approved', false)
            ->where('status', LeaveStatus::Pending->value)
            ->whereHas('user', fn($q) => 
                $q->where('role', '!=', UserRole::HR->value))
            ->filter(request()->only(['range', 'name']))
            ->get();

        $approved = LeaveRequest::where(function ($query) {
                $query->where('hr_approved', true)
                    ->where(function ($q) {
                        $q->where('status', LeaveStatus::Approved->value)
                            ->orWhere('status', LeaveStatus::Pending->value);
                    });
            })
            ->whereHas('user', fn($q) =>
                $q->where('role', '!=', value: UserRole::HR->value))
            ->filter(request()->only(['range', 'employee']))
            ->get();

            
        $rejected = LeaveRequest::where('hr_approved', false)
            ->where('status', LeaveStatus::Rejected->value)
            ->whereHas('user', fn($q) => 
                $q->where('role', '!=', UserRole::HR->value))
            ->filter(request()->only(['range', 'name']))
            ->get();

            return compact('pending', 'approved', 'rejected');
    }
}
