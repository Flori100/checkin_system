<?php

namespace App\Http\Controllers;

use Throwable;
use App\Models\Checkin;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Exports\CheckinsExport;
use Maatwebsite\Excel\Facades\Excel;

class CheckinController extends Controller
{
    public function index(){
        return view('checkin.index');
    }

    public function store(){
        try{
            Checkin::create([
                'user_id' => Auth::user()->id,
                'checkin_date' => Carbon::today()->toDateString(),
                'checkin_time' => Carbon::now()->format('H:i:s'),
            ]);

            return redirect()->route('checkin.success');
        }catch(Throwable $e){
            Log::error('Checkin failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Check-in failed. Please try again.');
        }
    }

    public function success(){
        return view('checkin.success');
    }

    public function export(){
        $parsedUrl = parse_url(Session::previousUrl());

        if(array_key_exists('query', $parsedUrl)){
            parse_str(parse_url(Session::previousUrl())['query'], $parsed);
        }

        return Excel::download(new CheckinsExport(
            yesterday: $parsed['yesterday'] ?? NULL,
            today: $parsed['today'] ?? NULL,
            week: $parsed['week'] ?? NULL,
            month: $parsed['month'] ?? NULL,
            employee: $parsed['employee'] ?? NULL,
            starting_date: $parsed['starting_date'] ?? NULL,
            ending_date: $parsed['ending_date'] ?? NULL
        ), 'checkins.xlsx');
    }
}
