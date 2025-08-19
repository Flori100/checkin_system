<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checkin;
use App\Models\User;
use App\UserRole;

class DashboardController extends Controller
{
    public function index(Request $request){
        $checkins = $this->getFilteredCheckins($request);
        $employees = $this->getEmployees();

        return view('dashboard.index', compact('checkins','employees'));
    }

    public function search(Request $request){
        return $this->index($request);
    }

    private function getFilteredCheckins($request){
        return Checkin::with('user:id,name,email')
            ->filter($request->only(['range', 'employee', 'starting_date', 'ending_date']))
            ->orderByDesc('created_at')
            ->get();
    }
    
    private function getEmployees()
    {
        return User::where('role', '!=', UserRole::Admin->value)->get();
    }
}
