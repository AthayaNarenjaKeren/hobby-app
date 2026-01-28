<?php

use App\Http\Controllers\HobbyController;
use Illuminate\Support\Facades\Route;

// Public route - Landing page
Route::get('/', [HobbyController::class, 'index'])->name('home');

// Admin routes - No authentication needed
Route::prefix('admin')->group(function () {
    Route::get('/hobbies', [HobbyController::class, 'admin'])->name('admin.hobbies');
    Route::get('/hobbies/create', [HobbyController::class, 'create'])->name('admin.hobbies.create');
    Route::post('/hobbies', [HobbyController::class, 'store'])->name('admin.hobbies.store');
    Route::get('/hobbies/{id}/edit', [HobbyController::class, 'edit'])->name('admin.hobbies.edit');
    Route::put('/hobbies/{id}', [HobbyController::class, 'update'])->name('admin.hobbies.update');
    Route::delete('/hobbies/{id}', [HobbyController::class, 'destroy'])->name('admin.hobbies.destroy');
});