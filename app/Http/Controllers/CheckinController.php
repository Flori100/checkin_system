<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UserRole;
use App\Models\User;
use App\Models\Checkin;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckinController extends Controller
{
    public function index(){
        return view('checkin.index');
    }

    public function store(){
        Checkin::create([
            'user_id' => Auth::user()->id,
            'checkin_date' => Carbon::today()->toDateString(),
            'checkin_time' => Carbon::now()->format('H:i:s'),
        ]);

        return redirect()->route('checkin.success');
    }

    public function success(){
        return view('checkin.success');
    }
}
