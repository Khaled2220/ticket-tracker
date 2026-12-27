<?php

use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('projects.index')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->middleware('can:create,App\Models\Project')
        ->name('projects.create');    

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->middleware('can:update,project')
        ->name('projects.edit');    

    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');

    Route::get('/tickets', [TicketController::class, 'index'])    
        ->name('tickets.index');

    Route::get('/tickets/create', [TicketController::class, 'create'])
        ->middleware('can:create,App\Models\Ticket')
        ->name('tickets.create');

    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])
        ->middleware('can:update,ticket')
        ->name('tickets.edit');    

    Route::post('/tickets', [TicketController::class, 'store'])
        ->name('tickets.store');

    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])
        ->name('tickets.update');

    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.updateStatus');

    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])
        ->name('tickets.destroy');  

    Route::get('/my-tickets', [TicketController::class, 'myTickets'])
        ->name('tickets.my');    
        
    Route::get('/tickets/{ticket}/comments', [CommentController::class, 'index'])
    ->name('comments.index');

    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');   
        
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('can:viewAny,App\Models\User')
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('can:create,App\Models\User')
        ->name('users.create');    

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('can:update,user')
        ->name('users.edit');    

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('can:delete,user')
        ->name('users.destroy');    

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');   
        
    Route::patch('/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');    

    Route::get('/projects/{project}/members', [ProjectMemberController::class, 'index'])
        ->middleware('can:update,project')
        ->name('projects.members'); 

    Route::post('/projects/{project}/members', [ProjectMemberController::class, 'store'])
        ->name('projects.members.store');

    Route::delete('/projects/{project}/members/{user}', [ProjectMemberController::class, 'destroy'])
        ->name('projects.members.destroy');    
});

require __DIR__.'/auth.php';
