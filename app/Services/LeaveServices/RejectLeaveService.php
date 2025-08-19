<?php

namespace App\Services\LeaveServices;

use App\LeaveStatus;
use Illuminate\Support\Facades\Auth;
use App\UserRole;
use App\Http\Requests\RejectReasonRequest;
use App\Models\LeaveRequest;

class RejectLeaveService{
    public function rejectLeave(RejectReasonRequest $request, $id){
        $leaveReq = LeaveRequest::where('id', $id)->first();

        $leaveReq->update([
            'status' => LeaveStatus::Rejected->value,
        ]);

        if(Auth::user()->role === UserRole::Manager->value){
            $leaveReq->update([
                'rejection_reason' => $request->rejection_reason,
                'rejected_by_id' => Auth::user()->id,
            ]);
        }else{
            $leaveReq->update([
                'rejection_reason' => $request->rejection_reason,
                'rejected_by_id' => Auth::user()->id,
            ]);
        }

        return $leaveReq;
    }
}