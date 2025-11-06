<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\Auth\RegisteredUserController;
use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;

// Public routes
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Wallet CRUD
    Route::get('/wallet', [WalletController::class, 'index']);
    Route::post('/wallet', [WalletController::class, 'store']);
    Route::get('/wallet/{id}', [WalletController::class, 'show']);
    Route::put('/wallet/{id}', [WalletController::class, 'update']);
    Route::delete('/wallet/{id}', [WalletController::class, 'destroy']);
    
    // Categories CRUD
    // Categories CRUD
    Route::get('/categories', [CategoriesController::class, 'index']);
    Route::post('/categories', [CategoriesController::class, 'store']);
    Route::get('/categories/{id}', [CategoriesController::class, 'show']);
    Route::put('/categories/{id}', [CategoriesController::class, 'update']);
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy']);
    
    // Transactions - Special routes (harus di atas {id})
    Route::get('/transactions/income', [TransactionController::class, 'income']);
    Route::get('/transactions/expense', [TransactionController::class, 'expense']);
    Route::get('/transactions/summary', [TransactionController::class, 'summary']);
    Route::get('/transactions/this-month', [TransactionController::class, 'thisMonth']);
    Route::get('/transactions/wallet/{wallet_id}', [TransactionController::class, 'byWallet']);
    
    // Transactions - Basic CRUD
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    Route::put('/transactions/{id}', [TransactionController::class, 'update']);
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
});