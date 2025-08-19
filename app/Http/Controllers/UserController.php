<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Http\Requests\UpdateUserRequest;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\Team;
use App\Models\Task;
use Maatwebsite\Excel\Facades\Excel;
use App\UserRole;
use App\Services\UserService;
use App\Models\Comment;

class UserController extends Controller
{
    public function __construct(private UserService $userService){
        //
    }
    public function export(){
        return Excel::download(new UsersExport(), 'not-checked-in-' . date('d-m-Y') . '.xlsx');
    }

    public function show($id){
        $user = User::findOrFail($id);
        $team = Team::where('id', $user->team_id)->first();
        $leaves = LeaveRequest::where('user_id', $user->id)
            ->with('user')
            ->latest()
            ->get();

        $tasks = Task::where('assigned_to', $id)
            ->latest()
            ->get();

        $activityFeed = Comment::where('user_id', $id)->get();

        return view('user.show', compact('user', 'team', 'leaves', 'tasks', 'activityFeed'));
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $teams = Team::all();
        $roles = UserRole::cases();
        return view('user.edit', compact('user', 'teams', 'roles'));
    }

    public function update(UpdateUserRequest $request, $id){
        $this->userService->edit($id, $request);
        return redirect()->back()->with('success', 'User updated successfully.');
    }

    public function destroy($id){
        $this->userService->destroy($id);
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
