<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaveRequestMail;
use App\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EmailController extends Controller
{
    public function leaveEmail(){
        $user = Auth::user();
        $HRs = User::where('role', UserRole::HR->value)->get();
        $admin = User::where('role', UserRole::Admin->value)->first();

        if($user->role === UserRole::Worker->value){
            $manager = $user->team?->manager;
            if($manager){
                Mail::to($manager->email)->send(new LeaveRequestMail());
            }
        }else if($user->role === UserRole::HR->value){
            Mail::to($admin->email)->send(new LeaveRequestMail());
            return redirect()->route('dashboard.index')->with('message', 'Email sent successfully!');
        }

        if($user->role === UserRole::Manager->value){
            foreach($HRs as $hr){
                Mail::to($hr->email)->send(new LeaveRequestMail());
            }
        }

        return redirect()->route('checkin.index')->with('message', 'Email sent successfully to superiors!');
    }
}
