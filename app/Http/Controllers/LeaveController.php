<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\RejectReasonRequest;
use Illuminate\Support\Facades\Auth;
use App\UserRole;
use App\Services\LeaveServices\ApproveLeaveService;
use App\Services\LeaveServices\StoreLeaveService;
use App\Services\LeaveServices\RejectLeaveService;
use App\Services\LeaveServices\LeaveQueryService;
use App\Services\LeaveServices\LeaveFormService;

class LeaveController extends Controller
{
    public function __construct(private ApproveLeaveService $approveLeaveService,
                                private StoreLeaveService $storeLeaveService,
                                private RejectLeaveService $rejectLeaveService,
                                private LeaveQueryService $leaveQueryService,
                                private LeaveFormService $leaveFormService){
        //
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if($user->role === UserRole::Manager->value){
            extract($this->leaveQueryService->getManagerLeaves($user));
        }else{
            extract($this->leaveQueryService->getHrLeaves());
        }

        return view('leave.index', compact('pending', 'approved', 'rejected'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = $this->leaveFormService->getLeaveTypes();
        $leavesLeft = $this->leaveFormService->getLeaveDaysLeft();
        return view('leave.create', compact('types', 'leavesLeft'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeaveRequest $request){
        if(Auth::user()->role !== UserRole::HR->value){
            $this->storeLeaveService->storeLeaveRequest($request);
        }else{
             $this->storeLeaveService->applyHRLeave($request);
        }
        

        //after leave request created, an email will be sent to manager, hr and admin
        return redirect()->route('request.email')->with('message', 'Leave request submitted!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function approve($id){
        $this->approveLeaveService->approveLeave($id);
        //send email to user to notify them that the leave is approved

        return redirect()->route('request-leaves.index')->with('message', 'Leave approved.');
    }

    public function reject(RejectReasonRequest $request, $id){
        $this->rejectLeaveService->rejectLeave($request, $id);
        //notify the worker via email

        return redirect()->route('request-leaves.index')->with('message', 'Leave rejected.');
    }
}
