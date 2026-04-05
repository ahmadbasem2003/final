<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('index','ams/parent');



Route::resource('tasks', TaskController::class);

Route::get('tasks-trashed',[TaskController::class,'trashed'])->name('tasks.trashed');
Route::get('tasks-restore/{id}',[TaskController::class,'restore'])->name('tasks.restore');
Route::delete('tasks-force-delete/{id}',[TaskController::class,'forceDelete'])->name('tasks.forceDelete');
