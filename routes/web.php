<?php

use App\Http\Controllers\CheckinController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AdminController;
use App\Models\LeaveRequest;
use App\Mail\LeaveRequestRejected;
use App\Mail\LeaveDayDeducted;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

Route::get('/', function () {
    return view('login.index');
})->name('home');

Route::get('/test-email', function () {
    $leave = LeaveRequest::with('user')->latest()->first();
    Mail::to($leave->user->email)->send(new LeaveRequestRejected($leave));
    return 'Test email sent!';
});

Route::get('/test-email/2', function () {
    $user = User::where('name', 'Test Account')->first();
    Mail::to($user->email)->send(new LeaveDayDeducted($user));
    return 'Test email sent!';
});

Route::middleware('blockIP')->group(function (){
    Route::get('auth/redirect', [GoogleLoginController::class, 'redirect'])->name('google.redirect');
    Route::get('auth/callback', [GoogleLoginController::class, 'callback'])->name('google.callback');

    //testing controller
    Route::post('login', [LoginController::class, 'login'])->name('login');
});

Route::get('login', [LoginController::class, 'show'])->name('login.view');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::middleware('isNotAdmin')->group(function(){
        Route::middleware('role:worker,manager')->group(function() {
            Route::middleware('hasNotCheckedIn')->group(function(){
                Route::get('checkin', [CheckinController::class, 'index'])->name('checkin.index');
                Route::post('checkin', [CheckinController::class, 'store'])->name('checkin.store');
                });
            
            Route::middleware('hasCheckedIn')->group(function(){
                Route::get('checkin/success', [CheckinController::class, 'success'])->name('checkin.success');
            });

            Route::post('tasks/show/{id}/comment/store', [CommentController::class, 'store'])->name('comments.store');
        });

        Route::resource('request-leaves', LeaveController::class);
        Route::get('request-leaves/search', [LeaveController::class, 'searchByName'])->name('searchByName');
        Route::get('/leave-requests/show', [LeaveController::class, 'show'])->name('leave.show');
        Route::get('/leave-requests/show/search', [LeaveController::class, 'search'])->name('leave.search');
        Route::delete('/leave-requests/delete/{id}', [LeaveController::class, 'destroy'])->name('leave.destroy');

        Route::middleware('hr')->group(function(){
            Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
            Route::get('dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');
            Route::get('dashboard/users-not-checked/export', [UserController::class, 'export'])->name('users.not.checked');
            Route::get('dashboard/checkins/export', [CheckinController::class, 'export'])->name('checkins.export');

            Route::resource('teams.members', TeamMemberController::class);
            Route::get('team/empty', [TeamController::class, 'noTeam'])->name('noTeam');
        });

        Route::middleware('role:hr,manager')->group( function () {
            Route::get('projects/edit/{projectId}', [ProjectController::class, 'edit'])->name('projects.edit');
            Route::delete('projects/delete/{projectId}', [ProjectController::class, 'delete'])->name('projects.delete');
            Route::patch('projects/update/{projectId}', [ProjectController::class, 'update'])->name('update.project');
            Route::patch('request-leaves/approve/{id}', [LeaveController::class, 'approve'])->name('leave.approve');
            Route::patch('request-leaves/reject/{id}', [LeaveController::class, 'reject'])->name('leave.reject');
            Route::resource('team', TeamController::class);
            Route::get('team/{teamId}/search', [TeamController::class, 'search'])->name('team.search');
        });

        Route::middleware('role:manager')->group(function () {
            Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
            Route::post('projects/store', [ProjectController::class, 'store'])->name('projects.store');

            Route::get('projects/{projectId}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
            Route::post('projects/{projectId}/tasks/store', [TaskController::class, 'store'])->name('tasks.store');
        });

        Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/show/{projectId}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('tasks/show/{id}', [TaskController::class, 'show'])->name('tasks.show');
        Route::patch('tasks/markInProgress/{task}', [TaskController::class, 'markInProgress'])->name('mark.inProgress');
        Route::patch('tasks/markDone/{task}', [TaskController::class, 'markDone'])->name('mark.done');
        Route::patch('tasks/markReview/{task}', [TaskController::class, 'markReview'])->name('mark.review');
        Route::patch('tasks/markTodo/{task}', [TaskController::class, 'markTodo'])->name('mark.todo');
        Route::patch('tasks/subtask/update/{taskid}', [TaskController::class, 'subtaskUpdate'])->name('subtask.update');
    });

    Route::middleware('admin')->group( function (){
        Route::get('admin/dashboard/manage-users', [AdminController::class, 'show'])->name('admin.show');
        Route::get('admin/dashboard/manage-users/edit/{id}', [UserController::class, 'edit'])->name('edit.user');
        Route::patch('admin/dashboard/manage-users/edit/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('admin/dashboard/manage-users/delete/{id}', [UserController::class, 'destroy'])->name('user.delete');
    });

    Route::get('user/show/{id}', [UserController::class, 'show'])->name('user.show');

    Route::get('send-mail/{leave}', [EmailController::class, 'leaveEmail'])->name('request.email');
});

