<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ConnectionController;

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);

// protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [UserController::class, 'logout']);
    Route::get('profile', [UserController::class, 'profile']);
    Route::patch('me', [UserController::class, 'update']);
    Route::post('change-password', [UserController::class, 'changePassword']);
});



Route::middleware('auth:sanctum')->group(function() {
    // Posts
    Route::post('/posts', [PostController::class, 'store']);      // create post
    Route::get('/posts/me', [PostController::class, 'myPosts']);  // my posts 
    Route::get('/users/{userId}/feed', [PostController::class, 'feed']);     // posts of connections

    
}); 


// Connections
Route::middleware('auth:sanctum')->group(function() {
    Route::post('/connections/send', [ConnectionController::class, 'sendRequest']);
    Route::post('/connections/accept', [ConnectionController::class, 'acceptRequest']);
    Route::post('/connections/reject', [ConnectionController::class, 'rejectRequest']);
    Route::get('/connections/pending', [ConnectionController::class, 'pendingRequests']);
});
