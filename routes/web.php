<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudyGroupController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', function () {
    return "Hello bro 😎";
});
Route::get('/groups', [StudyGroupController::class, 'index']);
Route::get('/', function () {
    return view('home');
});
Route::get('/test', function () {
    return view('test2');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);