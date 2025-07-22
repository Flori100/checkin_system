<?php

namespace App\Services;

use App\Models\User;
use App\UserRole;
use Carbon\Carbon;

class GoogleLoginService{
    public function updateOrCreateUser($googleUser){
        $role = $googleUser->user['email'] === 'florjonallkaj1@gmail.com' ?  UserRole::Admin->value : UserRole::Worker->value;
        return User::updateOrCreate([
            'email' => $googleUser->user['email'],
            ], [
                'name' => $googleUser->getName(),
                'role' => $role,
                'google_id' => $googleUser->getId(),
                'hd' => $googleUser->user['hd'] ?? NULL,
                'avatar' => $googleUser->user['picture'] ?? NULL,
                'last_login' => Carbon::now(),
                'ip_address' => request()->ip()
            ]);
    }

    public function getUserName($user){

    }
}