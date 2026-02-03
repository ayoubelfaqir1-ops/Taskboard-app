<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'isLoggedIn']);

Route::get('/dashboard', [TaskController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/add', [TaskController::class, 'addShow'])->name('task.add');
Route::post('/store', [TaskController::class, 'store'])->name('task.store');
Route::post('/edit/{id}', [TaskController::class, 'editShow'])->name('task.edit');
Route::put('/edit/{id}', [TaskController::class, 'update'])->name('task.update');
Route::post('/update-status/{id}', [TaskController::class, 'updateStatus'])->name('task.updateStatus');
Route::delete('/delete/{id}', [TaskController::class, 'destroy'])->name('task.destroy');

require __DIR__.'/auth.php';
