<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;


class Checkin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'checkin_date',
        'checkin_time',
        'checkout_time'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function scopeFilter($query, $filter){
        return $query
            ->when($filter['employee'] ?? false, fn($q, $id) => 
                $q->where('user_id', $id)
            )
            ->when($filter['starting_date'] ?? false, fn($q, $date) =>
                $q->whereDate('checkin_date', '>=', Carbon::parse($date))
            )
            ->when($filter['ending_date'] ?? false, fn($q, $date) =>
                $q->whereDate('checkin_date', '<=', Carbon::parse($date))
            )
            ->when($filter['range'] ?? false, function ($q, $range){
                    if($range === 'today'){
                        $q->whereDate('checkin_date', today());
                    } elseif ($range === 'yesterday'){
                        $q->whereDate('checkin_date', today()->subday());
                    } elseif ($range === 'week'){
                        $q->whereBetween('checkin_date', [now()->startOfWeek(), now()->endOfWeek()]);
                    } elseif ($range === 'month'){
                        $q->whereBetween('checkin_date', [now()->startOfMonth(), now()->endOfMonth()]);
                    } 
            });
    }
}
