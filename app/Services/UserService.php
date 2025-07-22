<?php

namespace App\Services;
use App\Models\User;
use App\UserRole;

class UserService{
    public function getAddableWorkers(){
        return User::where('role', UserRole::Worker->value)
                ->whereNull('team_id')
                ->get();
    }

    public function getAddableManagers(){
        return User::where('role', UserRole::Manager->value)
                ->whereNull('team_id')
                ->get();
    }
}