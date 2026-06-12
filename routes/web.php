<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DeveloperProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RmsController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureEnterprise;
use Illuminate\Support\Facades\Route;

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('store');
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
});

// Admin/Enterprise Routes (Enterprise users only, cannot be accessed by freelancers)
Route::middleware(['auth', EnsureEnterprise::class])->prefix('admin')->name('admin.')->group(function () {
    // Enterprise Dashboard
    Route::get('/enterprises', [RmsController::class, 'enterpriseDashboard'])
        ->name('enterprises.index');

    // Enterprise Applicants
    Route::get('/enterprises/applicants', [RmsController::class, 'enterpriseApplicants'])
        ->name('enterprises.applicants');

    // Enterprise Interviews
    Route::get('/enterprises/interviews', [RmsController::class, 'enterpriseInterviews'])
        ->name('enterprises.interviews');

    // Enterprise Reports
    Route::get('/enterprises/reports', [RmsController::class, 'enterpriseReports'])
        ->name('enterprises.reports');
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', [RmsController::class, 'index'])->name('home');

// Protected Routes (Authenticated users only)
Route::middleware('auth')->group(function () {
    // Freelancer-only routes
    Route::middleware(\App\Http\Middleware\EnsureFreelancer::class)->group(function () {
        // User (Freelancer) Dashboard
        Route::get('/dashboard', [RmsController::class, 'dashboard'])->name('dashboard');
        
        // Freelancer pages
        Route::get('/candidates', [RmsController::class, 'candidates'])->name('candidates');
        Route::get('/applications', [RmsController::class, 'applications'])->name('applications');
        Route::get('/profile', [DeveloperProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [DeveloperProfileController::class, 'update'])->name('profile.update');
        Route::get('/interviews', [RmsController::class, 'interviews'])->name('interviews');
        Route::get('/offers', [RmsController::class, 'offers'])->name('offers');
        Route::get('/reports', [RmsController::class, 'reports'])->name('reports');
    });

    // Jobs CRUD (General authenticated access, but actions ensure correct roles)
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');

    // Applications Actions
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
    Route::post('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
});
