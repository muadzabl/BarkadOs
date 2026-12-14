<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama aplikasi (Login, Dashboard, POS, Antrean, Payroll, Master Data)
Route::get('/', [AppController::class, 'index'])->name('home');

// Halaman Publik Antrean (Booking Pelanggan & Layar Display TV)
Route::get('/antrean/booking', [QueueController::class, 'bookingPage'])->name('queue.booking');
Route::get('/antrean/display', [QueueController::class, 'displayPage'])->name('queue.display');

// Autentikasi
Route::prefix('api/auth')->group(function () {
    Route::get('/csrf', [AuthController::class, 'csrf']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout']);
});

// Endpoint Publik Antrean & SSE Real-Time
Route::get('/api/queue/public', [QueueController::class, 'publicList']);
Route::get('/api/queue/booking', [QueueController::class, 'bookingGet']);
Route::post('/api/queue/booking', [QueueController::class, 'bookingStore']);
Route::get('/api/queue/events', [QueueController::class, 'events']);

// Endpoint Terautentikasi (Owner, Kasir, Kapster)
Route::middleware('role')->prefix('api')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/payroll', [PayrollController::class, 'index'])->middleware('role:owner,kapster');

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->whereNumber('id');
    Route::post('/transactions', [TransactionController::class, 'store']);

    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/barbers', [BarberController::class, 'index']);

    Route::get('/queue', [QueueController::class, 'index']);
    Route::post('/queue', [QueueController::class, 'store']);
    Route::put('/queue', [QueueController::class, 'update']);
    Route::delete('/queue', [QueueController::class, 'destroy']);

    Route::get('/stock', [StockController::class, 'index']);
    Route::put('/stock', [StockController::class, 'update']);

    // Khusus Owner
    Route::middleware('role:owner')->group(function () {
        Route::post('/services', [ServiceController::class, 'store']);
        Route::match(['put', 'patch'], '/services', [ServiceController::class, 'update']);
        Route::delete('/services', [ServiceController::class, 'destroy']);

        Route::post('/barbers', [BarberController::class, 'store']);
        Route::match(['put', 'patch'], '/barbers', [BarberController::class, 'update']);
        Route::delete('/barbers', [BarberController::class, 'destroy']);

        Route::post('/stock', [StockController::class, 'store']);
        Route::delete('/stock', [StockController::class, 'destroy']);

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::match(['put', 'patch'], '/users', [UserController::class, 'update']);
        Route::delete('/users', [UserController::class, 'destroy']);
    });
});
