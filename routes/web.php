<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::controller(TaskController::class)->group(
    function (){
        Route::get('/Task', [TaskController::class, 'index'])->name('Task.index');
        Route::post('/Task', [TaskController::class, 'store'])->name('Task.store');
        Route::patch('/Task/{id}', [TaskController::class, 'update'])->name('Task.update');
        Route::delete('/Task/{id}', [TaskController::class, 'destroy'])->name('Task.destroy');
});
Route::get('/', function () {
    return view('Task.index');
});
