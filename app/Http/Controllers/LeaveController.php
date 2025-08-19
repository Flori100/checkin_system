<?php

namespace App\Http\Controllers;

use App\Mail\LeaveRequestRejected;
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
use App\Services\LeaveServices\LeaveNotificationService;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Mail\LeaveApproved;
use Illuminate\Support\Facades\Mail;

class LeaveController extends Controller
{
    public function __construct(private ApproveLeaveService $approveLeaveService,
                                private StoreLeaveService $storeLeaveService,
                                private RejectLeaveService $rejectLeaveService,
                                private LeaveQueryService $leaveQueryService,
                                private LeaveFormService $leaveFormService,
                                private LeaveNotificationService $leaveNotificationService){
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
            $leave = $this->storeLeaveService->storeLeaveRequest($request);
            return redirect()->route('request.email', compact('leave'));
        }else{
             $this->storeLeaveService->applyHRLeave($request);
             return redirect()->back()->with('success', 'Leave created!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $leaves = LeaveRequest::where('user_id', Auth::user()->id)
                            ->filter(request()->only('range'))
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('leave.show', compact('leaves'));
    }

    public function search(Request $request){
        $query = LeaveRequest::query()->where('user_id', Auth::user()->id);

        if(request()->filled('start_date')){
            $query->where('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }

        $leaves = $query->get();

        return view('leave.show', compact('leaves'));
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
    public function destroy($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->delete();

        return redirect()->back()->with('success', 'Leave deleted successfully!');
    }

    public function approve($id){
        $this->approveLeaveService->approveLeave($id);
        $leave = LeaveRequest::with('user')->findOrFail($id);

        $this->leaveNotificationService->sendApprovalNotification($leave);

        return redirect()->route('request-leaves.index')->with('success', 'Leave approved.');
    }

    public function reject(RejectReasonRequest $request, $id){
        $leave = $this->rejectLeaveService->rejectLeave($request, $id);
        $leave->load('user');

        $this->leaveNotificationService->sendRejectionNotification($leave);

        return redirect()->route('request-leaves.index')->with('success', 'Leave rejected.');
    }
}
