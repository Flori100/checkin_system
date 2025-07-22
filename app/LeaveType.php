<?php

namespace App;

enum LeaveType: string
{
    case Vacation = 'vacation';
    case Sick = 'sick';
    case Family = 'family';
    case MaternityLeave = 'maternity leave';
    case Other = 'other';
}
