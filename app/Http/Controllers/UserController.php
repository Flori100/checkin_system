<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\User;
use App\Models\Team;
use Maatwebsite\Excel\Facades\Excel;
use App\UserRole;

class UserController extends Controller
{
    public function export(){
        return Excel::download(new UsersExport(), 'not-checked-in-' . date('d-m-Y') . '.xlsx');
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $teams = Team::all();
        $roles = UserRole::cases();
        return view('user.edit', compact('user', 'teams', 'roles'));
    }
}
