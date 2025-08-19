<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'progress',
        'description',
        'project_id',
        'priority',
        'status',
        'started_at',
        'completed_at',
        'due_date',
        'assigned_to'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function subtasks()
    {
        return $this->hasMany(SubTask::class);
    }
}
