<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\HeroSlideController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TeamController;

// FRONTEND PAGES
Route::get('/', function () {
    $slides = \App\Models\HeroSlide::where('is_active', 1)->orderBy('sort_order')->get();
    return view('index', compact('slides'));
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/course', 'course')->name('course');
Route::view('/feature', 'feature')->name('feature');
Route::view('/team', 'team')->name('team');
Route::view('/contact', 'contact')->name('contact');
Route::view('/404', '404')->name('404');

// LOGIN / REGISTER PAGES
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// ADMIN DASHBOARD ROUTES
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/update-profile', [ProfileController::class, 'updateProfile'])->name('update.profile');

    // --- COURSES ROUTES ---
    // Using resource for standard CRUD (store, update, destroy)
    Route::resource('courses', CourseController::class)->only(['store', 'update', 'destroy']);
    
    // Custom routes for AJAX functionality
    Route::get('courses/{id}/edit-data', [CourseController::class, 'editData']);
    Route::get('courses/{id}/detail', [CourseController::class, 'detail']);
    Route::post('courses/{id}/toggle', [CourseController::class, 'toggle']);

    // --- HERO SLIDES ROUTES ---
    Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
    // Changed {heroSlide} to {id} to match JS fetch calls
    Route::put('/hero-slides/{id}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
    Route::delete('/hero-slides/{id}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
    Route::post('/hero-slides/{id}/toggle', [HeroSlideController::class, 'toggle'])->name('hero-slides.toggle');
    Route::get('/hero-slides/{id}/edit-data', [HeroSlideController::class, 'editData'])->name('hero-slides.edit-data');

    // --- SETTINGS ROUTES ---
    Route::post('/settings/about', [SettingController::class, 'updateAbout'])->name('settings.about.update');
    Route::post('/settings/goal', [SettingController::class, 'updateGoal'])->name('settings.goal.update');

    // --- FEATURES ROUTES ---
    Route::post('/features', [FeatureController::class, 'store'])->name('features.store');
    // Changed {feature} to {id} to match JS fetch calls
    Route::put('/features/{id}', [FeatureController::class, 'update'])->name('features.update');
    Route::delete('/features/{id}', [FeatureController::class, 'destroy'])->name('features.destroy');
    Route::post('/features/{id}/toggle', [FeatureController::class, 'toggle'])->name('features.toggle');
    Route::get('/features/{id}/edit-data', [FeatureController::class, 'editData'])->name('features.edit-data');

    // --- TEAM ROUTES ---
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
    Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');
    Route::post('/teams/{team}/toggle', [TeamController::class, 'toggle'])->name('teams.toggle');
    Route::get('/teams/{team}/edit-data', [TeamController::class, 'editData'])->name('teams.edit-data');
});