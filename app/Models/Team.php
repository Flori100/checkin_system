<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\UserRole;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'manager_id',
    ];

    public function workers(){
        return $this->hasMany(User::class)
            ->where('role', UserRole::Worker->value);
    }
    public function members(){
        return $this->hasMany(User::class);
    }

    public function manager(){
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function projects(){
        return $this->hasMany(Project::class);
    }
}
