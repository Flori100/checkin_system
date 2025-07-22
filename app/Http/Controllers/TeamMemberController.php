<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\User;
use App\UserRole;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberRequest $request, $id)
    {
        $team = Team::where('id', $id)->first();
        if(!$team){
            abort(404);
        }

        $prevManager = User::where('team_id', $id)->first();
        if($prevManager){
            $prevManager->team_id = NULL;
        }
        $prevManager->save();

        $userID = $request->validated('user_id');
        $user = User::where('id', $userID)->first();
        if($user->team_id === NULL){
            $user->team_id = $id;
        }
        $user->save();
        if($user->role === UserRole::Manager->value){
            $team->manager_id = $userID;
        }
        $team->save();

        return redirect()->route('team.show', $id)->with('message', 'User assigned to this team successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMemberRequest $request, $id, $userId)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
