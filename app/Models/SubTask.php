<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubTask extends Model
{
    protected $fillable = [
        'task_id',
        'title',
        'completed',
    ];
    
    public function task(){
        $this->belongsTo(Task::class);
    }
}
