<?php

namespace App\Services\LeaveServices;

use App\LeaveStatus;
use Illuminate\Support\Facades\Auth;
use App\UserRole;
use App\Http\Requests\RejectReasonRequest;
use App\Models\LeaveRequest;
use App\Models\HistoryLog;

class RejectLeaveService{
    public function rejectLeave(RejectReasonRequest $request, $id){
        $leaveReq = LeaveRequest::with('user')->where('id', $id)->first();
        $user = $leaveReq->user;

        $dLeft = $user->leave_days_current + $user->leave_days_previous;

        $leaveReq->update([
            'status' => LeaveStatus::Rejected->value,
        ]);

        if(Auth::user()->role === UserRole::Manager->value){
            $leaveReq->update([
                'rejection_reason' => $request->rejection_reason,
                'rejected_by_id' => Auth::user()->id,
            ]);

            HistoryLog::create([
                'user_id' => $user->id,
                'action' => 'Leave Rejected',
                'start_date' => $leaveReq->start_date,
                'end_date' => $leaveReq->end_date,
                'description' => $leaveReq->reason,
                'leave_days_left' => $dLeft,
                'rejected_by_id' => Auth::user()->id,
                'rejected_by_name' => Auth::user()->name,
                'rejection_reason' => $request->rejection_reason,
            ]);

        }else{
            $leaveReq->update([
                'rejection_reason' => $request->rejection_reason,
                'rejected_by_id' => Auth::user()->id,
            ]);

            HistoryLog::create([
                'user_id' => $user->id,
                'action' => 'Leave Rejected',
                'start_date' => $leaveReq->start_date,
                'end_date' => $leaveReq->end_date,
                'description' => $leaveReq->reason,
                'leave_days_left' => $dLeft,
                'rejected_by_id' => Auth::user()->id,
                'rejected_by_name' => Auth::user()->name,
                'rejection_reason' => $request->rejection_reason,
            ]);
        }
    }
}