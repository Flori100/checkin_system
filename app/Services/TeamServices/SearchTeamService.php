<?php

namespace App\Services\TeamServices;

use App\Services\TeamServices\TeamQueryService;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\UserRole;

class SearchTeamService{

    public function __construct(private TeamQueryService $teamQueryService){
        //
    }
    public function search($team){
        $query = User::query()->where('team_id', $team->id);

        if(Auth::user()->role === UserRole::HR->value){
            $query = User::query()->where('team_id', $team->id);
        }
        
        $search = strtolower(trim(request('search')));
        $query->where(function($q) use ($search) {
            $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
            ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
        });
        $members = $query->get();

        if($members->isNotEmpty()){
            return $this->teamQueryService->formatMembersWithLeaveStatus($members);
        }

        return collect();
    }
}