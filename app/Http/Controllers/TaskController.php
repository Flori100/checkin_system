<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\Subtask;
use Illuminate\Support\Facades\Auth;
use App\TaskStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class TaskController extends Controller
{
    public function index(){
        $tasks = Task::where('assigned_to', Auth::id())->with('project')->get();
        return view('tasks.index', compact('tasks'));
    }
    public function create($id){
        $project = Project::findOrFail($id);
        $team = $project->team;
        $teamMembers = $team->workers->merge([$team->manager]);
        return view('tasks.create', compact('project', 'teamMembers'));
    }

    public function store(StoreTaskRequest $request){
        $attributes = $request->validated();
        $subtasks = $attributes['subtasks'] ?? [];
        unset($attributes['subtasks']);
        $task = Task::create($attributes);
        
        foreach($subtasks as $title){
            Subtask::create([
                'task_id' => $task->id,
                'title' => $title,
                'completed' => false,
            ]);
        }
        
        return redirect()->route('projects.show', $task->project_id)->with('success', 'Task created successfully!');
    }

    public function show($id){
        $task = Task::findOrFail($id);
        return view('tasks.show', compact('task'));
    }

    public function markInProgress($id){
        $task = Task::findOrFail($id);
        $task->status = TaskStatus::In_progress->value;

        if($task->subtasks->count() > 0) {
            $completed = $task->subtasks->where('completed', true)->count();
            $total = $task->subtasks->count();
            $task->progress = $total > 0 ? round(($completed / $total) * 100) : 0;
        } else {
            $task->progress = 25;
        }

        if($task->started_at === null) {
            $task->started_at = now();
        }
        if($task->completed_at !== null) {
            $task->completed_at = null;
        }
        $task->save();

        return redirect()->route('tasks.show', $id)->with('success', 'Task is started!');
    }

    public function markDone($id){
        $task = Task::findOrFail($id);
        $task->status = TaskStatus::Completed->value;
        $task->progress = 100;
        $task->completed_at = now();
        $task->save();

        return redirect()->route('tasks.show', $id)->with('success', 'Task marked as completed successfully!');
    }

    public function markReview($id){
        $task = Task::findOrFail($id);
        $task->status = TaskStatus::Review->value;

        if($task->subtasks->count() > 0) {
            $completed = $task->subtasks->where('completed', true)->count();
            $total = $task->subtasks->count();
            $task->progress = $total > 0 ? round(($completed / $total) * 100) : 0;
        } else {
            $task->progress = 75;
        }

        $task->save();

        return redirect()->route('tasks.show', $id)->with('success', 'Task is in review!');
    }

    public function subtaskUpdate(Request $request, $id){
        $task = Task::findOrFail($id);

        $checkedIds = $request->input('subtasks', []);

        $Allsubtasks = Subtask::where('task_id', $id)->get();
        $cnt = 0;
        foreach($Allsubtasks as $subtask){
            $subtask->completed = in_array($subtask->id, $checkedIds);
            $subtask->save();
            if ($subtask->completed) {
                $cnt++;
            }
        }

        $task->progress = round(($cnt / $Allsubtasks->count()) * 100);

        if($Allsubtasks->where('completed', false)->count() === 0){
            $task->status = TaskStatus::Review->value;
            $task->completed_at = null;
        }else{
            $task->status = TaskStatus::In_progress->value;
            $task->completed_at = null;
        }

        $task->save();
        return redirect()->route('tasks.show', $id)->with('success', 'Subtasks updated successfully!');

    }
}
