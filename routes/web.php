<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\MyRequestsController;
use App\Http\Controllers\User\AllocatedResourcesController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrganizationsController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ExternalProductController;

// Public / Guest Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Routes (Complete with show, edit, update, destroy)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('organizations', OrganizationsController::class);
    Route::resource('resources', ResourceController::class);
    Route::resource('requests', RequestController::class);
    Route::resource('allocations', AllocationController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});

// User Routes (Complete with show, edit, update, destroy + notifications)
Route::middleware(['auth', 'role:admin,user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::resource('requests', MyRequestsController::class);
    Route::get('/allocations', [AllocatedResourcesController::class, 'index'])->name('allocations.index');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

// External Product API Integration
Route::get('/external-products', [ExternalProductController::class, 'index'])->name('external.products');
