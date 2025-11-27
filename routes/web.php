<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('jobs', JobController::class)->only(['index', 'show']);
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('apply.store');

    Route::middleware('isAdmin')->group(function () {
        Route::resource('jobs', JobController::class)->except(['index', 'show']);
        Route::get('/applicants', [ApplicationController::class, 'index'])->name('applications.index');
        Route::put('/applications/{id}', [ApplicationController::class, 'update'])->name('applications.update');
        Route::get('/applications/export', [ApplicationController::class, 'export'])->name('applications.export');
        Route::post('/jobs/import', [JobController::class, 'import'])->name('jobs.import');
    });
});
