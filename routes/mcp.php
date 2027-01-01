<?php

use App\Http\Controllers\McpController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

if (! function_exists('base64url')) { function base64url(string $value): string { return rtrim(strtr(base64_encode($value), '+/', '-_'), '='); } }

Route::get('/.well-known/oauth-protected-resource', [McpController::class, 'protectedResourceMetadata']);
Route::get('/.well-known/oauth-authorization-server', [McpController::class, 'authorizationServerMetadata']);
Route::post('/oauth/register', [McpController::class, 'registerClient']);
Route::get('/oauth/authorize', [McpController::class, 'authorize']);
Route::post('/oauth/token', [McpController::class, 'token']);
Route::match(['GET','POST'], '/mcp', [McpController::class, 'handle'])->withoutMiddleware(['web', ValidateCsrfToken::class]);
