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

    public function edit($id, $request){
        $user = User::findOrFail($id);
        $attributes = $request->validated();

        $user->update($attributes);
        $user->save();
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->checkins()->delete();
        $user->delete();
    }
}