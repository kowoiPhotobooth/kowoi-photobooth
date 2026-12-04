<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoboothController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PhotoboothController::class, 'start'])->name('booth.start');

Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/payment', [PhotoboothController::class, 'payment'])->name('booth.payment');
Route::post('/session', [PhotoboothController::class, 'createSession'])->name('booth.session.create');

Route::get('/booth/{sessionCode}', [PhotoboothController::class, 'capture'])->name('booth.capture');
Route::post('/booth/{sessionCode}/photo', [PhotoboothController::class, 'storePhoto'])->name('booth.photo.store');

Route::get('/booth/{sessionCode}/preview', [PhotoboothController::class, 'preview'])->name('booth.preview');
Route::post('/booth/{sessionCode}/strip', [PhotoboothController::class, 'saveStrip'])->name('booth.strip.save');

Route::get('/booth/{sessionCode}/result', [PhotoboothController::class, 'result'])->name('booth.result');