<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/alert-with-mail', [ProductController::class, 'alert_with_mail'])->name('alert_with_mail');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

