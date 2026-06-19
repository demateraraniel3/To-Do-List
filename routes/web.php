<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
return redirect()->route('tasks.index');
});

Route::get('/todos', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/todos', [TaskController::class, 'store'])->name('tasks.store');
Route::post('/todos/{id}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

