<?php

namespace App\Services;

use App\Models\Checkin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CheckinService
{
    public function checkinToday(): void
    {
        Checkin::create([
            'user_id' => Auth::id(),
            'checkin_date' => Carbon::today()->toDateString(),
            'checkin_time' => Carbon::now()->format('H:i:s'),
        ]);
    }
}