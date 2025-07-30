<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberIDRequest;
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
    public function update(Request $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id, $user)
    {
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

        return redirect()->route('team.show', $id)->with('message', 'User assigned to this team successfully!');
    }
}
