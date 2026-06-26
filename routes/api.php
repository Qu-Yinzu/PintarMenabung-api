<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function (){
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/currencies', [MasterDataController::class, 'getCurrencies']);
    Route::get('/categories', [MasterDataController::class, 'getCategories']);
    Route::get('/wallets', [WalletController::class, 'index']);
    Route::get('/wallets/{id}', [WalletController::class, 'show']);
    Route::post('/wallets', [WalletController::class, 'store']);
    Route::put('/wallets/{id}', [WalletController::class, 'update']);
    Route::delete('/wallets/{id}', [WalletController::class, 'destroy']);
    Route::apiResource('transactions', TransactionController::class)->only(['index', 'store', 'destroy']);
    Route::get('/reports/summary-by-category/{type}', [ReportController::class, 'summaryBycategory']);
});
