<?php

namespace App\Console\Commands;

use App\LeaveStatus;
use App\Models\User;
use Illuminate\Console\Command;
use App\UserRole;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaveDayDeducted;

class DeductLeaveForNoCheckin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkin:deduct-leave';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Deduct leave days for missing check-in's";

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->toDateString();

        $users = User::with([
            'checkins' => fn($query) => $query->whereDate('checkin_date', $today), 
            'leaveRequests'
            ])
            ->whereNotIn('role', [UserRole::Admin->value, UserRole::HR->value])
            ->get();
        

        if(now()->isWeekend()){
            return;
        }else{
            foreach($users as $user){
                $hasCheckin = $user->checkins->isNotEmpty();

                if(!$hasCheckin){
                    $hasValidLeaveToday = $user->leaveRequests->contains(function ($leave) use ($today){
                        return $leave->status === LeaveStatus::Approved->value &&
                                $leave->start_date <= $today &&
                                $leave->end_date >= $today;
                    });

                    if(!$hasValidLeaveToday){
                        $this->deductDays($user);
                    }
                }
            }
        }
    }

    private function deductDays($user){
        if($user->leave_days_previous > 0){
            $user->leave_days_previous -= 1;
        }else{
            $user->leave_days_current -= 1;
        }

        Mail::to($user->email)->send(new LeaveDayDeducted($user));
        $user->save();
        Log::info('Deduced a leave day from ' . $user->name);
    }
}
