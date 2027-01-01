<?php
use App\Http\Controllers\McpController; use Illuminate\Support\Facades\Route;
if (!function_exists('base64url')) { function base64url(string $v): string { return rtrim(strtr(base64_encode($v), '+/', '-_'), '='); } }
Route::get('/.well-known/oauth-protected-resource',[McpController::class,'protectedResourceMetadata']);
Route::get('/.well-known/oauth-authorization-server',[McpController::class,'authorizationServerMetadata']);
Route::post('/oauth/register',[McpController::class,'registerClient']);
Route::match(['GET','POST'],'/oauth/authorize',[McpController::class,'authorize'])->middleware('web');
Route::post('/oauth/token',[McpController::class,'token']);
Route::match(['GET','POST'],'/mcp',[McpController::class,'handle'])->withoutMiddleware(['web',\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
