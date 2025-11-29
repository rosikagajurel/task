<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tasks'/TaskController::class);
Route::patch('/tasks/{task}/complete', [TaskController::class, 'markComplete'])
     ->name('tasks.complete');
