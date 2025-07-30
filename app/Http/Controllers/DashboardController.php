<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checkin;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(){
        $checkins = Checkin::with('user:id,name,email')
            ->filter(request()->all())
            ->orderByDesc('created_at')
            ->get();

        $employees = User::select('id', 'name')
            ->get();

        return view('dashboard.index', compact('checkins','employees'));
    }

    public function search(Request $request){
        $employeeId = $request->input('employee');
        $startDate = $request->input('starting_date');
        $endDate = $request->input('ending_date');

        $checkins = Checkin::with('user')
            ->when($employeeId, fn($q) => $q->where('user_id', $employeeId))
            ->when($startDate, fn($q) => $q->whereDate('checkin_date', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('checkin_date', '<=', $endDate))
            ->orderbyDesc('checkin_date')
            ->get();
        
        $employees = User::select('id', 'name')
            ->get();

        return view('dashboard.index', compact('checkins','employees'));
    }
}
