<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Checkin;

class hasCheckedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $hasCheckedIn = Checkin::where('user_id', $user->id)
                                ->whereDate('checkin_date', Carbon::today())
                                ->exists();

        if(!$hasCheckedIn){
            return redirect()->route('checkin.index')->with('message', 'You have not checked in today.');

        }
        return $next($request);
    }
}
