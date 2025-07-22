<?php


namespace App\Services\LeaveServices;

use App\Http\Requests\StoreLeaveRequest;;
use App\Models\LeaveRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Services\LeaveServices\LeaveValidationService;
use App\Models\HistoryLog;

class StoreLeaveService{

    public function __construct(private LeaveValidationService $leaveValidationService,
                                private ApproveLeaveService $approveLeaveService){
        //
    }
    public function storeLeaveRequest(StoreLeaveRequest $request): LeaveRequest{
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        if(!$this->leaveValidationService->enoughLeaveDays($user, $start, $end)){
            throw \Illuminate\Validation\ValidationException::withMessages([
                'leave' => 'You do not have enough leave days!',
            ]);
        }

        if(!$this->leaveValidationService->isLeaveValid($user, $start, $end)){
            throw \Illuminate\Validation\ValidationException::withMessages([
                'leave' => 'Leave with these dates is not valid!',
            ]);
        }

        $validated = $request->validated();
        $validated['user_id'] = $user->id;

        return LeaveRequest::create($validated);
    }

    public function applyHRLeave(StoreLeaveRequest $request){
        $leaveReq = $this->storeLeaveRequest($request);

        $log = HistoryLog::create([
            'user_id' => Auth::user()->id,
            'action' => 'Approved',
            'start_date' => $leaveReq->start_date,
            'end_date' => $leaveReq->end_date,
            'description' => $leaveReq->reason,
        ]);

        $this->approveLeaveService->finalizeLeaveApproval($leaveReq, Auth::user(), $log);
    }
}