<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Services\LeaveServices\LeaveNotificationService;

class EmailController extends Controller
{
    public function __construct(private LeaveNotificationService $notifier) {}

    public function leaveEmail(LeaveRequest $leave)
    {
        $this->notifier->notifySuperiors($leave);
        return redirect()->back()->with('success', 'Email sent successfully to superiors!');
    }
}
