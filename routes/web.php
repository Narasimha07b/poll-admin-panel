<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoteManagementController;
use Illuminate\Support\Facades\Route;

// Public voting page
Route::get('/', [VoteController::class, 'show'])->name('vote.show');
Route::get('/vote', [VoteController::class, 'show'])->name('vote.show');

// Vote submission (public, but validated server-side)
Route::post('/vote', [VoteController::class, 'store'])->name('vote.store');

// Live results endpoint (public)
Route::get('/polls/{poll}/results', [VoteController::class, 'results'])->name('vote.results');

// Authentication routes (public)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes (protected by auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Poll routes (protected by auth middleware)
    Route::resource('polls', PollController::class);
    Route::post('/polls/{poll}/activate', [PollController::class, 'activate'])->name('polls.activate');
    Route::post('/polls/{poll}/deactivate', [PollController::class, 'deactivate'])->name('polls.deactivate');
    
    // Vote management routes (protected by auth middleware)
    Route::get('/admin/votes', [VoteManagementController::class, 'all'])->name('admin.votes.all');
    Route::get('/admin/polls/{poll}/votes', [VoteManagementController::class, 'index'])->name('admin.votes.index');
    Route::post('/admin/polls/{poll}/votes/release', [VoteManagementController::class, 'release'])->name('admin.votes.release');
});
