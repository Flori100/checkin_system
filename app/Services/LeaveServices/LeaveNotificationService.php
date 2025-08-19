<?php

namespace App\Services\LeaveServices;

use App\Models\LeaveRequest;
use App\Models\User;
use App\UserRole;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaveRequestMail;
use App\Mail\LeaveApproved;
use App\Mail\LeaveRequestRejected;

class LeaveNotificationService
{
    public function notifySuperiors(LeaveRequest $leave): void
    {
        $leave->load('user');
        $user = $leave->user;
        $HRs = User::where('role', UserRole::HR->value)->get();

        if ($user->role === UserRole::Worker->value) {
            $manager = $user->team?->manager;

            if ($manager) {
                Mail::to($manager->email)->send(new LeaveRequestMail($leave, $manager->name));
            }
        }

        foreach ($HRs as $hr) {
            Mail::to($hr->email)->send(new LeaveRequestMail($leave, $hr->name));
        }
    }

    public function sendApprovalNotification(LeaveRequest $leave)
    {
        Mail::to($leave->user->email)->send(new LeaveApproved($leave->user->name, $leave));
    }

    public function sendRejectionNotification(LeaveRequest $leave)
    {
        Mail::to($leave->user->email)->send(new LeaveRequestRejected($leave));
    }
}
