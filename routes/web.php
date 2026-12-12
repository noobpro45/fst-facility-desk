<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityMapController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportCommentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportRatingController;
use App\Http\Controllers\ReportStatusController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::match(['get', 'post'], '/locale/{locale}', [LocaleController::class, 'switch'])
    ->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/maps', [FacilityMapController::class, 'index'])->name('maps.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/reports/history', [ReportController::class, 'history'])->name('reports.history');
    Route::resource('reports', ReportController::class);
    Route::patch('/reports/{report}/assign', [ReportStatusController::class, 'assign'])->name('reports.assign');
    Route::patch('/reports/{report}/claim', [ReportStatusController::class, 'claim'])->name('reports.claim');
    Route::patch('/reports/{report}/status', [ReportStatusController::class, 'update'])->name('reports.status.update');

    Route::post('/reports/{report}/comments', [ReportCommentController::class, 'store'])->name('reports.comments.store');
    Route::delete('/reports/{report}/comments/{comment}', [ReportCommentController::class, 'destroy'])->name('reports.comments.destroy');
    Route::post('/reports/{report}/rating', [ReportRatingController::class, 'store'])->name('reports.ratings.store');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::middleware('role:admin,petugas')->prefix('operations')->name('operations.')->group(function () {
        Route::get('/desk', [DashboardController::class, 'operationsDesk'])->name('desk');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/overview', [DashboardController::class, 'adminOverview'])->name('overview');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('locations', LocationController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');
    });
});
