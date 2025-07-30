<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function show(Request $request){
        $users = User::with('team')
                ->when($request->filled('role'), function($query) use ($request){
                    $query->where('role', $request->role);
                })
                ->get();

        return view('admin.show', compact('users'));
    }
}
