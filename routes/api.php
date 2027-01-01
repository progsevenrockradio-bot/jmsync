<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth.agent:api-token', 'throttle:60,1'])->prefix('v1')->group(function () {
    Route::get('/me', function (Request $request) { $user = $request->user('api-token'); $token = $user->currentApiToken(); return response()->json(['user' => $user->only(['id','name','email','type']), 'abilities' => $token?->abilities ?? [], 'expires_at' => $token?->expires_at]); });
    Route::get('categories', [CategoryController::class, 'index'])->middleware('ability:categories:read');
    Route::get('categories/{category}', [CategoryController::class, 'show'])->middleware('ability:categories:read');
    Route::get('posts', [PostController::class, 'index'])->middleware('ability:posts:read');
    Route::get('posts/{post}', [PostController::class, 'show'])->middleware('ability:posts:read');
    Route::post('posts', [PostController::class, 'store'])->middleware('ability:posts:write');
    Route::match(['put','patch'], 'posts/{post}', [PostController::class, 'update'])->middleware('ability:posts:write');
    Route::get('projects', [ProjectController::class, 'index'])->middleware('ability:projects:read');
    Route::get('projects/{project}', [ProjectController::class, 'show'])->middleware('ability:projects:read');
    Route::post('projects', [ProjectController::class, 'store'])->middleware('ability:projects:write');
    Route::match(['put','patch'], 'projects/{project}', [ProjectController::class, 'update'])->middleware('ability:projects:write');
    Route::get('contact-messages', [ContactMessageController::class, 'index'])->middleware('ability:contact-messages:read');
    Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->middleware('ability:contact-messages:read');
    Route::patch('contact-messages/{contactMessage}', [ContactMessageController::class, 'update'])->middleware('ability:contact-messages:write');
});
