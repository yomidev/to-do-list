<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/',[TaskController::class,'index'])->name('tasks.index');
Route::post('/create',[TaskController::class, 'store'])->name('tasks.store');
Route::put('/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/delete/{id}', [TaskController::class, 'delete'])->name('tasks.delete');
