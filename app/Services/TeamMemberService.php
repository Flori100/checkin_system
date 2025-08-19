<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use App\UserRole;

class TeamMemberService{
    public function destroy($id, $user){
        $team = Team::where('id', $id)->first();
        if(!$team){
            abort(404, 'No such team exists!');
        }

        $user = User::where('id', $user)->first();

        if(!$user){
            abort(404, 'User does not exists!');
        }

        if($user->team_id !== NULL){
            $user->team_id = NULL;
        }

        $user->save();
    }

    public function store($request, $id){
        $team = Team::where('id', $id)->first();
        if(!$team){
            abort(404);
        }

        $userID = $request->validated('user_id');
        $user = User::where('id', $userID)->first();
        if(!$user){
            abort(404, 'User not found');
        }
        if($user->team_id === NULL){
            $user->team_id = $id;
        }

        $prevManager = User::where('team_id', $id)
                            ->where('role', UserRole::Manager->value)
                            ->first();
        
        if($user->role === UserRole::Manager->value){
            $team->manager_id = $userID;
            if($prevManager){
                    $prevManager->team_id = NULL;
                $prevManager->save();
            }
        }

        $user->save();
        $team->save();
    }
}