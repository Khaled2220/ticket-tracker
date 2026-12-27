<?php

use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    Route::get('/projects', [ProjectController::class, 'index']);

    Route::get('/tickets', [TicketController::class, 'index']);

    Route::post('/tickets', [TicketController::class, 'store']);

    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
        ->middleware('can:view,ticket');

    Route::put('/tickets/{ticket}', [TicketController::class, 'update']);

    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus']);

    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy']);

    Route::get('/tickets/{ticket}/comments', [CommentController::class, 'index']);

    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store']);

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
});
