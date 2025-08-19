<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use Illuminate\Http\Request;
use App\Services\TeamMemberService;

class TeamMemberController extends Controller
{
    public function __construct(private TeamMemberService $teamMember){
        //
    }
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
        $this->teamMember->store($request, $id);

        return redirect()->route('team.show', $id)->with('success', 'User assigned to this team successfully!');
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
        $this->teamMember->destroy($id, $user);

        return redirect()->route('team.show', $id)->with('success', 'User removed from this team successfully!');
    }
}
