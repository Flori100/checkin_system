<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LeaveRequest;
use App\LeaveStatus;
use Illuminate\Support\Facades\Log;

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
    protected $description = 'Auto rejects pending leave requests which ending date has passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $leaves = LeaveRequest::where('status', LeaveStatus::Pending->value)
                                ->where('end_date', '<', now())
                                ->get();
        if($leaves->isEmpty()){
            return;
        }

        foreach($leaves as $leave){
            $leave->status = LeaveStatus::Rejected->value;
            $leave->rejection_reason = 'Was not approved before the end date.';
            $leave->save();

            Log::info("Auto-rejected leave request ID {$leave->id} for user ID {$leave->user_id}.");
        }

    }
}
