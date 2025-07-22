<?php


namespace App\Services\LeaveServices;

use App\LeaveStatus;
use App\Models\LeaveRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\HistoryLog;
use App\UserRole;
use Carbon\CarbonPeriod;
use App\Services\LeaveServices\LeaveValidationService;

class ApproveLeaveService{

    public function __construct(private LeaveValidationService $leaveValidationService){
        //
    }

    public function approveLeave($id){
        //marrim leave request
        $leaveReq = LeaveRequest::with('user')->where('id',$id)->first();
        
        //marrim userin qe ka kerkuar lejen
        /** @var \App\Models\User $user */
        $user = $leaveReq->user;

        $start = Carbon::parse($leaveReq->start_date);
        $end = Carbon::parse($leaveReq->end_date);

        if(!$this->leaveValidationService->enoughLeaveDays($user, $start, $end)){
            throw \Illuminate\Validation\ValidationException::withMessages([
                'leave' => 'User does not have enough leave days for this request!',
            ]);
        }

        if(!$this->leaveValidationService->isLeaveValid($user, $start, $end)){
            throw \Illuminate\Validation\ValidationException::withMessages([
                'leave' => 'Leave overlaps!',
            ]);
        }

        $this->applyApproval($leaveReq);

        if((
            $user->role === UserRole::Worker->value &&
            $leaveReq->manager_approved &&
            $leaveReq->hr_approved
            ) || 
            (
            $user->role === UserRole::Manager->value &&
            $leaveReq->hr_approved
            ) ||
            (
            $user->team_id === null && 
            $leaveReq->hr_approved
            )
        ){
            $log = $this->logInitialApproval($user, $leaveReq);
        }else{
            return;
        }
        
        //kontrollojm nese leja eshte pranuar nga menaxheri dhe hr ose vetem nga hr nqs menaxheri ka kerkuar lejen
        if($user->team_id === null && $leaveReq->hr_approved || 
        $leaveReq->hr_approved && $leaveReq->manager_approved && $user->role === UserRole::Worker->value || 
        $user->role === UserRole::Manager->value && $leaveReq->hr_approved)
        {
            $this->finalizeLeaveApproval($leaveReq, $user, $log);
        }
    }

    private function logInitialApproval(User $user, LeaveRequest $leaveReq): HistoryLog{
        return HistoryLog::create([
            'user_id' => $user->id,
            'action' => 'Approved',
            'start_date' => $leaveReq->start_date,
            'end_date' => $leaveReq->end_date,
            'description' => $leaveReq->reason,
        ]);
    }

    private function applyApproval(LeaveRequest $leaveReq){
        if(Auth::user()->role === UserRole::Manager->value){
            $leaveReq->update([
                'manager_approved' => true,
            ]);
        }
        
        if(Auth::user()->role === UserRole::HR->value){
            $leaveReq->update([
                'hr_approved' => true,
            ]);
        }
    }

    public function finalizeLeaveApproval(LeaveRequest $leaveReq, User $user, HistoryLog $log){
        $leaveReq->status = LeaveStatus::Approved->value;
        $leaveReq->save();
        
        //marrim lejet e vitit te kaluar dhe te ketij viti
        $prev = $user->leave_days_previous;
        $curr = $user->leave_days_current;

        $start = Carbon::parse($leaveReq->start_date);
        $end = Carbon::parse($leaveReq->end_date);

        $requestedDays = $this->calculateLeaveDays($start, $end);

        $totalLeave = $user->leave_days_current + $user->leave_days_previous;

        $log->update([
            'leave_days_left' => $totalLeave - $requestedDays,
        ]);

        if($prev > 0){
            if($requestedDays >= $prev){
                $requestedDays -=  $prev;
                $prev = 0;
                $curr -= $requestedDays;
            }else{
                $prev -= $requestedDays;
                $requestedDays = 0;
            }
        }else{
            $curr -= $requestedDays;
        }
        
        $user->leave_days_current = $curr;
        $user->leave_days_previous = $prev;
        $user->save();
    }

    private function calculateLeaveDays(Carbon $start, Carbon $end){
        $period = CarbonPeriod::create($start, $end);

        return collect($period)->filter(fn($date) => !$date->isWeekend())->count();
    }
}

    