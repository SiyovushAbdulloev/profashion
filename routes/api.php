<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/{user}/comments', [CommentController::class, 'userComments']);
Route::get('/posts/{post}/comments', [CommentController::class, 'postComments']);
Route::apiResource('/users', UserController::class);
Route::apiResource('/users.posts', PostController::class);
Route::apiResource('/users.posts.comments', CommentController::class);
