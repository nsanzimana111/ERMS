<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\RequireLogin;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(RequireLogin::class)->group(function () {
    Route::get('/', fn () => redirect()->route('job-positions.index'))->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/jobpositions', [JobPositionController::class, 'index'])->name('job-positions.index');
    Route::post('/jobpositions', [JobPositionController::class, 'store'])->name('job-positions.store');

    Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants.index');
    Route::post('/applicants', [ApplicantController::class, 'store'])->name('applicants.store');

    Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
    Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');
    Route::get('/marks/{mark}/edit', [MarkController::class, 'edit'])->name('marks.edit');
    Route::put('/marks/{mark}', [MarkController::class, 'update'])->name('marks.update');
    Route::delete('/marks/{mark}', [MarkController::class, 'destroy'])->name('marks.destroy');

    Route::get('/report', [ReportController::class, 'index'])->name('reports.index');
});
