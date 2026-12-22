
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
// ========================================
// Dashboard Redirect
// ========================================

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->isAdmin()) {
        return redirect()->route('ecommerce');
    }

    return redirect()->route('farmer.dashboard');
})->name('dashboard');


// ========================================
// Authentication Routes
// ========================================

Route::middleware('guest')->group(function () {
    Route::get('/signin', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/signin', [LoginController::class, 'login'])
        ->name('login.submit');

    Route::get('/signup', function () {
        return view('pages.auth.signup', [
            'title' => 'Sign Up',
        ]);
    })->name('signup');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// Admin Routes
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Admin Dashboard
    Route::get('/ecommerce', function () {
        return view('pages.dashboard.ecommerce', [
            'title' => 'E-commerce Dashboard',
        ]);
    })->name('ecommerce');

    // Calendar
    Route::get('/calendar', function () {
        return view('pages.calendar', [
            'title' => 'Calendar',
        ]);
    })->name('calendar');

    // Profile
    Route::get('/profile', function () {
        return view('pages.profile', [
            'title' => 'Profile',
        ]);
    })->name('profile');

    // Forms
    Route::get('/form-elements', function () {
        return view('pages.forms.form-elements', [
            'title' => 'Form Elements',
        ]);
    })->name('form-elements');

    // Tables
    Route::get('/basic-tables', function () {
        return view('pages.tables.basic-tables', [
            'title' => 'Basic Tables',
        ]);
    })->name('basic-tables');

    // Blank Page
    Route::get('/blank', function () {
        return view('pages.pages.blank', [
            'title' => 'Blank',
        ]);
    })->name('blank');

    // Error Page
    Route::get('/error-404', function () {
        return view('pages.errors.error-404', [
            'title' => 'Error 404',
        ]);
    })->name('error-404');

    // Charts
    Route::get('/line-chart', function () {
        return view('pages.chart.line-chart', [
            'title' => 'Line Chart',
        ]);
    })->name('line-chart');

    Route::get('/bar-chart', function () {
        return view('pages.chart.bar-chart', [
            'title' => 'Bar Chart',
        ]);
    })->name('bar-chart');

    // UI Elements
    Route::get('/alerts', function () {
        return view('pages.ui-elements.alerts', [
            'title' => 'Alerts',
        ]);
    })->name('alerts');

    Route::get('/avatars', function () {
        return view('pages.ui-elements.avatars', [
            'title' => 'Avatars',
        ]);
    })->name('avatars');

    Route::get('/badge', function () {
        return view('pages.ui-elements.badge', [
            'title' => 'Badges',
        ]);
    })->name('badge');

    Route::get('/buttons', function () {
        return view('pages.ui-elements.buttons', [
            'title' => 'Buttons',
        ]);
    })->name('buttons');

    Route::get('/images', function () {
        return view('pages.ui-elements.images', [
            'title' => 'Images',
        ]);
    })->name('images');

    Route::get('/videos', function () {
        return view('pages.ui-elements.videos', [
            'title' => 'Videos',
        ]);
    })->name('videos');

});


// ========================================
// Farmer Routes
// ========================================

Route::middleware(['auth', 'role:farmer'])->group(function () {

    Route::get('/farmer/dashboard', function () {
        return view('pages.dashboard.farmer');
    })->name('farmer.dashboard');

});


// ========================================
// Legacy URLs
// ========================================

Route::redirect('/badges', '/badge');
