<?php

use App\Http\Controllers\CheckinController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('login.index');
})->name('home');

Route::get('auth/redirect', [GoogleLoginController::class, 'redirect'])->name('google.redirect');
Route::get('auth/callback', [GoogleLoginController::class, 'callback'])->name('google.callback');

//testing controller
Route::post('login', [LoginController::class, 'login'])->name('login');
Route::get('login', [LoginController::class, 'show'])->name('login.view');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::get('checkin', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('checkin', [CheckinController::class, 'store'])->name('checkin.store');
    Route::get('checkin/success', [CheckinController::class, 'success'])->name('checkin.success');

    Route::resource('request-leaves', LeaveController::class);
    Route::patch('request-leaves/approve/{id}', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::patch('request-leaves/reject/{id}', [LeaveController::class, 'reject'])->name('leave.reject');

    Route::get('team/empty', [TeamController::class, 'noTeam'])->name('noTeam');
    Route::get('team/{teamId}/search', [TeamController::class, 'search'])->name('team.search');
    Route::resource('team', TeamController::class);

    Route::resource('teams.members', TeamMemberController::class);

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('send-mail', [EmailController::class, 'leaveEmail'])->name('request.email');
});

