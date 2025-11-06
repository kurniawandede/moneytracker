<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\Auth\RegisteredUserController;
use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::middleware('auth:sanctum')->post('/logout', [AuthenticatedSessionController::class, 'destroy']);


Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/wallet', [WalletController::class, 'index']);
Route::post('/wallet', [WalletController::class, 'store']);
Route::get('/categories', [CategoriesController::class, 'index']);
Route::post('/categories', [CategoriesController::class, 'store']);
Route::get('/transactions', [TransactionController::class, 'index']);           
Route::post('/transactions', [TransactionController::class, 'store']);          
Route::get('/transactions/{id}', [TransactionController::class, 'show']);      
Route::put('/transactions/{id}', [TransactionController::class, 'update']);     
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']); 
    