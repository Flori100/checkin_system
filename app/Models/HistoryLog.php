<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoryLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'action',
        'start_date',
        'end_date',
        'description',
        'leave_days_used',
        'leave_days_left',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function approvedBy(){
        return $this->belongsTo(User::class, 'approved_by_id');
    }
}
