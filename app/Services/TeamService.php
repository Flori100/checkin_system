<?php

namespace App\Services;

use App\Models\Team;

class TeamService{
    public function destroy($id){
        $team = Team::where('id', $id)->first();
        if($team->manager){
            $team->manager->team_id = NULL;
            $team->manager->save();
        }

        foreach($team->members as $member){
            $member->team_id = NULL;
            $member->save();
        }

        if(!$team){
            abort(404, 'Team does not exist!');
        }

        $team->delete();
    }
}