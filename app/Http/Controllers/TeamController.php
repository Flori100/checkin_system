<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Services\TeamServices\SearchTeamService;
use App\Services\TeamServices\TeamQueryService;
use Illuminate\Support\Facades\Auth;
use App\UserRole;
use App\Services\UserService;

class TeamController extends Controller
{
    public function __construct(private TeamQueryService $teamQueryService,
                                private SearchTeamService $searchTeamService,
                                private UserService $userService){
        //
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(Auth::user()->role === UserRole::HR->value){
            $teams = Team::all();
            return view('team.hr.index', compact('teams'));
        }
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $team = $this->teamQueryService->getTeam($id);

        return match(Auth::user()->role) {
            UserRole::Manager->value => $this->showForManager($team),
            UserRole::HR->value => $this->showForHR($team),
            default => abort(403)
        };
    }

    private function showForManager($team){
        $members = $this->teamQueryService->getMembersWithLeaveRequests($team);
            
        return view('team.index', [
            'members' => $members ?? collect(),
            'noTeam' => false,
            'team' => $team
        ]);
    }

    private function showForHR($team){
        $id = $team->id;
        $members = $this->teamQueryService->getMembersWithLeaveRequests($team);
        $manager = $this->teamQueryService->getManagerWithLeaveRequests($team);
        $workers = $this->userService->getAddableWorkers();
        $managers = $this->userService->getAddableManagers();
            
        return view("team.hr.show", 
            compact('team', 'members', 'manager', 'workers', 'managers', 'id'));
    }

    public function noTeam(){
        return view('team.index', [
            'members' => collect(),
            'noTeam' => true,
            'team' => null
        ]);
    }

    public function search(Request $request, $teamId){
        $team = $this->teamQueryService->getTeam($teamId);

        if (!$team) {
            return redirect()->route('noTeam');
        }

        $member = $this->searchTeamService->search($team);
        
        return view('team.search', [
            'team' => $team,
            'members' => $member,
            'noTeam' => false,
        ]);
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
    public function update(Request $request, string $id)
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
