<?php

namespace App\Services\LeaveServices;

use App\LeaveType;
use Illuminate\Support\Facades\Auth;

class LeaveFormService
{
    public function getLeaveTypes(): array
    {
        return LeaveType::cases();
    }

    public function getLeaveDaysLeft(): int
    {
        $user = Auth::user();
        return $user->leave_days_current + $user->leave_days_previous;
    }
}
