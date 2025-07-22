<?php

namespace App\Console\Commands;

use App\Models\LeaveRequest;
use Illuminate\Console\Command;
use App\LeaveStatus;
use Illuminate\Support\Facades\Log;

class CleanExpiredLeaveRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaveReq:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deletes pending leave requests whose start date has passed, 
                                approved leave requests that have ended
                                and rejected leaves 1 week after they are rejected.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredLeaves = LeaveRequest::where('status', LeaveStatus::Pending->value)
            ->where('start_date', '<', now())
            ->get();
        
        foreach($expiredLeaves as $leave){
            $user = $leave->user;
            $leave->delete();

            Log::info("Cleaned expired pending leaves for user {$leave->user_id}");
            //send mail
        }

        $approvedLeaves = LeaveRequest::where('status', LeaveStatus::Approved->value)
            ->where('end_date', '<', now())
            ->get();

        foreach($approvedLeaves as $leave){
            $leave->delete();
        }

        $rejectedLeaves = LeaveRequest::where('status', LeaveStatus::Rejected->value)
            ->where('updated_at', '<', now()->subweek())
            ->get();

        foreach ($rejectedLeaves as $leave) {
            $leave->delete();
        }

        $this->info("Deleted {$expiredLeaves->count()} expired pending leaves.");
        $this->info("Deleted {$approvedLeaves->count()} expired approved leaves.");
        $this->info("Deleted {$rejectedLeaves->count()} rejected leaves older than 1 week.");

    }
}
