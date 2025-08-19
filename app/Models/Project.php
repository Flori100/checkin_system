<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'team_id',
        'created_by',
        'description',
        'status',
        'start_date',
        'end_date'
    ];

    public function team(){
        return $this->belongsTo(Team::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function comments(){
        return $this->hasManyThrough(Comment::class, Task::class);
    }
}
