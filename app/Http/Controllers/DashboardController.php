<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checkin;
use App\UserRole;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(){
        $checkins = Checkin::with('user:id,name,email')
            ->orderByDesc('created_at')
            ->get();

        $employees = User::where('role', UserRole::Worker->value)
            ->select('id', 'name')
            ->get();

        return view('dashboard.index', compact('checkins','employees'));
    }
}
