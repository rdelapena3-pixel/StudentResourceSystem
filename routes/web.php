<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\MyRequestsController;
use App\Http\Controllers\User\AllocatedResourcesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrganizationsController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\ReportController;

// Public / Guest Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.submit');

// Authenticated Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin-Only Routes & Actions (Protected by auth + role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('organizations', OrganizationsController::class)->only(['index', 'store', 'destroy']);
    Route::resource('resources', ResourceController::class)->only(['index', 'store', 'destroy']);
    Route::resource('requests', RequestController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('allocations', AllocationController::class)->only(['index', 'store', 'destroy']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});

// Shared / Regular User Routes & Actions (Protected by auth + role:admin,user)
Route::middleware(['auth', 'role:admin,user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/requests', [MyRequestsController::class, 'index'])->name('requests.index');
    Route::post('/requests', [MyRequestsController::class, 'store'])->name('requests.store');
    Route::delete('/requests/{id}', [MyRequestsController::class, 'destroy'])->name('requests.destroy');
    Route::get('/allocations', [AllocatedResourcesController::class, 'index'])->name('allocations.index');
});
