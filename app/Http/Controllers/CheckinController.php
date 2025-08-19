<?php

namespace App\Http\Controllers;

use Throwable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Exports\CheckinsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\CheckinService;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function __construct(private CheckinService $checkinService)
    {
        //
    }
    public function index(){
        return view('checkin.index');
    }

    public function store(){
        try{
            $this->checkinService->checkinToday();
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
        return Excel::download(new CheckinsExport(
            range: request()->query('range'),
            employee: request()->query('employee'),
            starting_date: request()->query('starting_date'),
            ending_date: request()->query('ending_date'),
        ), 'checkins.xlsx');
    }
}
