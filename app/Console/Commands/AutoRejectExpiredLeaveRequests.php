<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LeaveRequest;
use App\LeaveStatus;
use Illuminate\Support\Facades\Log;
use App\Mail\LeaveRequestRejected;
use Illuminate\Support\Facades\Mail;

class AutoRejectExpiredLeaveRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:reject-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto rejects pending leave requests which starting date has started.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $leaves = LeaveRequest::with('user')
                                ->where('status', LeaveStatus::Pending->value)
                                ->where('start_date', '<=', today())
                                ->get();
        if($leaves->isEmpty()){
            return;
        }

        foreach($leaves as $leave){
            $leave->status = LeaveStatus::Rejected->value;
            $leave->rejection_reason = 'Leave was not approved in time.';
            $leave->save();

            Log::info("Auto-rejected leave request ID {$leave->id} for user ID {$leave->user_id}.");
            Mail::to($leave->user->email)->send(new LeaveRequestRejected($leave));
        }

    }
}
