<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\UserRole;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateProjectRequest;
use App\TaskStatus;
use App\Models\Task;
use Carbon\Carbon;

class ProjectController extends Controller
{
    public function index(){
        if(Auth::user()->role === UserRole::Manager->value || Auth::user()->role === UserRole::Worker->value) {
            $projects = Project::where('team_id', Auth::user()->team_id)
                ->get();
        }else if(Auth::user()->role === UserRole::HR->value) {
            $projects = Project::all();
        }
        
        return view('projects.index', compact('projects'));  
    }

    public function create(){
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request){
        $attributes = $request->validated();
        $attributes['created_by'] = Auth::user()->id;
        $attributes['team_id'] = Auth::user()->team_id;

        Project::create($attributes);

        return redirect()->route('team.show', Auth::user()->team_id)->with('success', 'Project created successfully!');
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);

        $tasks = Task::where('project_id', $project->id)->get();
        $completedTasks = $tasks->where('status', TaskStatus::Completed->value)->count();
        $tasksInReview = $tasks->where('status', TaskStatus::Review->value)->count();
        $tasksInProgress = $tasks->where('status', TaskStatus::In_progress->value)->count();
        
        //Working rate calculation
        $workingRate = $tasks->count() > 0
            ? (($tasksInProgress * 0.5) + ($tasksInReview * 0.75) + ($completedTasks * 1) )/ $tasks->count() * 100
            : 0;
        

        //Performance calculation
        $taskCnt = $tasks->count();

        $lateTasks = $tasks->filter(function ($task) {
            return Carbon::parse($task->completed_at)->gt(Carbon::parse($task->due_date));
        })->count();

        $delayRate = $taskCnt > 0 ? ($lateTasks / $taskCnt) * 100 : 0;

        // assuming $workingRate is already calculated (0–100)
        $averagePerformance = $workingRate - $delayRate;
        $averagePerformance = max(0, min(100, round($averagePerformance)));

        $completed = Task::whereNotNull('completed_at')
            ->where('completed_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(function ($task) {
                return Carbon::parse($task->completed_at)->format('Y-m-d');
            });

        $labels = [];
        $data = [];

        $period = Carbon::now()->subDays(6);

        for ($i = 0; $i < 7; $i++) {
            $day = $period->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $day;
            $data[] = isset($completed[$day]) ? count($completed[$day]) : 0;
        }

        $activity = $project->comments;

        return view('projects.show', compact('project', 'completedTasks', 'workingRate', 'averagePerformance', 'labels', 'data', 'activity'));
    }

    public function edit($id){
        return view('projects.edit', [
            'project' => Project::findOrFail($id)
        ]);
    }

    public function update(UpdateProjectRequest $request, $id){
        $project = Project::findOrFail($id);

        $validated = $request->validated();

        $project->update($validated);

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Project updated successfully!');
    }

    public function delete($id){
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
