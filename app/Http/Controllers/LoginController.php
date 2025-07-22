<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\UserRole;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        Auth::login($user);

        
        if($user->role === UserRole::Worker->value || $user->role === UserRole::Manager->value){
            return view('checkin.index');
        }else if($user->role === UserRole::HR->value){
            return redirect()->route('dashboard.index');
        }
    }

    public function show(){
        return redirect()->route('home');
    }
}
