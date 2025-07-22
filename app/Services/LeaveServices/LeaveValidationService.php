<?php


namespace App\Services\LeaveServices;

use App\LeaveStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\UserRole;
use Carbon\CarbonPeriod;

class LeaveValidationService{
    public function isLeaveValid(User $user, Carbon $start, Carbon $end){
        $overlap = $user->leaveRequests()
            ->where('status', LeaveStatus::Approved->value)
            ->where(function ($q) use ($start, $end){
                $q->whereBetween('start_date', [$start, $end])
                    ->orWhereBetween('end_date', [$start, $end]);
            })->exists();
        
        if(Auth::user()->role === UserRole::Manager->value){
            $managerOverlap = $user->leaveRequests()
                ->where('status', LeaveStatus::Pending->value)
                ->where('manager_approved', true)
                ->where(function ($q) use ($start, $end) {
                    $q->where('start_date', '<=', $end)
                    ->where('end_date', '>=', $start);
                })->exists();
            
            if($managerOverlap) {
                return false;
            }
        }

        if(Auth::user()->role === UserRole::HR->value){
             $hrOverlap = $user->leaveRequests()
                ->where('status', LeaveStatus::Pending->value)
                ->where('hr_approved', true)
                ->where(function ($q) use ($start, $end) {
                    $q->where('start_date', '<=', $end)
                    ->where('end_date', '>=', $start);
                })->exists();

            if($hrOverlap) {
                return false;
            }
        }

        if($overlap){
            return false;
        }

        return true;
    }

    public function enoughLeaveDays(User $user, Carbon $start, Carbon $end): bool{
        $period = CarbonPeriod::create($start, $end);
        $availableDays = $user->leave_days_previous + $user->leave_days_current;
        $leaveDays = collect($period)
            ->filter(fn($date) => !$date->isWeekend())
            ->count();

        return $leaveDays <= $availableDays;
    }
}