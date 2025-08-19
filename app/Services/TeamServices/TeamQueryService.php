<?php

namespace App\Services\TeamServices;

use App\Models\Team;
use App\Models\User;
use App\UserRole;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Null_;

class TeamQueryService{

    public function getMembersWithLeaveRequests($team){
        $members = $team->workers;

        if($members->isNotEmpty()){
            return $this->formatMembersWithLeaveStatus($members);
        }

        return collect();
    }   

    public function getManagerWithLeaveRequests($team){
        $manager = $team->manager;

        if($manager){
            return $this->formatMembersWithLeaveStatus($manager);
        }

        return null;
    } 

    public function getTeam($id){
        return Team::with(['members.leaveRequests'])->where('id', $id)->first();
    }

    public function formatMembersWithLeaveStatus($members){
        $today = now();

        $format = function ($user) use ($today){
            $currentLeave = $user->leaveRequests
                ->filter(fn($leave) =>
                    $leave->status === 'approved' &&
                    Carbon::parse($leave->start_date)->lessThanOrEqualTo($today) &&
                    Carbon::parse($leave->end_date)->greaterThanOrEqualTo($today)
                )
                ->sortBy('start_date')
                ->first();

            $user->status_label = $currentLeave ? 'On Leave' : 'Active';
            $user->return_date = $currentLeave
                ? Carbon::parse($currentLeave->end_date)->format('Y-m-d')
                : null;

            $nextLeave = $user->leaveRequests
                ->filter(fn($leave) =>
                    $leave->status === 'approved' &&
                    Carbon::parse($leave->start_date)->greaterThanOrEqualTo($today)
                )
                ->sortBy('start_date')
                ->first();

            $user->next_leave_start = $nextLeave
                ? Carbon::parse($nextLeave->start_date)->format('Y-m-d')
                : null;

            return $user;
        };
        
        if($members instanceof \Illuminate\Support\Collection) {
            return $members->map($format);
        }

        return $format($members);
    }
}