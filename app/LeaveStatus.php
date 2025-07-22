<?php

namespace App;

enum LeaveStatus:string
{
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Pending = 'pending';
}
