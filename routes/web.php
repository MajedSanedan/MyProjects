<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('projects');
});

Route::resource('projects',ProjectController::class);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::post('projects/{project}/tasks',[TaskController::class,'store']);
Route::patch('/projects/{project}/tasks/{task}',[TaskController::class,'update']);
Route::get('/profile',[ProfileController::class,'index']);
Route::patch('/profile',[ProfileController::class,'update']);
