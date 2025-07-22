<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeaveRequest;
use App\Models\HistoryLog;
use Carbon\Carbon;

class HistoryLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveRequests = LeaveRequest::all();

        foreach($leaveRequests as $leave){
            $user = $leave->user;
            $leave_days_total = $user->leave_days_current + $user->leave_days_previous;
            $daysUsed = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
            $daysLeft = max(0, $leave_days_total - $daysUsed);
            
            HistoryLog::create([
                'user_id' => $leave->user_id,
                'action' => 'requested leave', 
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'description' => 'Requested leave',
                'leave_days_used' => $daysUsed,
                'leave_days_left' => $daysLeft,
                'created_at' => $leave->created_at,
            ]);
        }
    }
}
