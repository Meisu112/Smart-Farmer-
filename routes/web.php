<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\FarmerDashboardController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\CropActivityController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WeatherController;

// ========================================
// Dashboard Redirect
// ========================================

Route::get('/', function () {
    if (!auth()->check()) {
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

Route::post('/signup', [RegisterController::class, 'register'])
    ->name('register');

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

    // Farmer Dashboard
    Route::get('/farmer/dashboard', [FarmerDashboardController::class, 'index'])
        ->name('farmer.dashboard');


    // ========================================
    // Farm Management
    // ========================================

    Route::prefix('farmer/farms')
        ->name('farmer.farms.')
        ->group(function () {

            Route::get('/', [FarmController::class, 'index'])
                ->name('index');

            Route::get('/create', [FarmController::class, 'create'])
                ->name('create');

            Route::post('/', [FarmController::class, 'store'])
                ->name('store');

            Route::get('/{farm}/edit', [FarmController::class, 'edit'])
                ->name('edit');

            Route::put('/{farm}', [FarmController::class, 'update'])
                ->name('update');

            Route::delete('/{farm}', [FarmController::class, 'destroy'])
                ->name('destroy');

        });


    // ========================================
    // Crop Management
    // ========================================

    Route::prefix('farmer/crops')
        ->name('farmer.crops.')
        ->group(function () {

            Route::get('/', [CropController::class, 'index'])
                ->name('index');

            Route::get('/create', [CropController::class, 'create'])
                ->name('create');

            Route::post('/', [CropController::class, 'store'])
                ->name('store');

            Route::get('/{crop}/edit', [CropController::class, 'edit'])
                ->name('edit');

            Route::put('/{crop}', [CropController::class, 'update'])
                ->name('update');

            Route::delete('/{crop}', [CropController::class, 'destroy'])
                ->name('destroy');

        });


    // ========================================
    // Crop Activity Management
    // ========================================

    Route::prefix('farmer/crops/{crop}/activities')
        ->name('farmer.crops.activities.')
        ->group(function () {

            Route::get('/', [CropActivityController::class, 'index'])
                ->name('index');

            Route::get('/create', [CropActivityController::class, 'create'])
                ->name('create');

            Route::post('/', [CropActivityController::class, 'store'])
                ->name('store');

            Route::get('/{cropActivity}', [CropActivityController::class, 'show'])
                ->name('show');

            Route::get('/{cropActivity}/edit', [CropActivityController::class, 'edit'])
                ->name('edit');

            Route::put('/{cropActivity}', [CropActivityController::class, 'update'])
                ->name('update');

            Route::delete('/{cropActivity}', [CropActivityController::class, 'destroy'])
                ->name('destroy');

        });


    // ========================================
    // Transaction Management
    // ========================================

    Route::prefix('farmer/transactions')
        ->name('farmer.transactions.')
        ->controller(TransactionController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->name('index');

            Route::get('/create', 'create')
                ->name('create');

            Route::post('/', 'store')
                ->name('store');

            Route::get('/{transaction}/edit', 'edit')
                ->name('edit');

            Route::put('/{transaction}', 'update')
                ->name('update');

            Route::delete('/{transaction}', 'destroy')
                ->name('destroy');

        });


    // ========================================
    // Weather Management
    // ========================================

    Route::get('/farmer/weather', [WeatherController::class, 'index'])
        ->name('farmer.weather');

});


// ========================================
// Legacy URLs
// ========================================

Route::redirect('/badges', '/badge');
