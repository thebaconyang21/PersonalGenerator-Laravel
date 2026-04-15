<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
Route::post('/store', [ProfileController::class, 'store'])->name('profile.store');
Route::post('/clear', [ProfileController::class, 'clear'])->name('profile.clear');