<?php

use App\Http\Controllers\Api\StockTransferController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('stock_transfers')->group(function () {
    Route::get('/index', [StockTransferController::class, 'index']);
    Route::get('/statusFilter', [StockTransferController::class, 'statusFilter']);
    Route::post('/store', [StockTransferController::class, 'store']);
    Route::post('/change_status', [StockTransferController::class, 'changeStatus']);
    Route::get('/info_details', [StockTransferController::class, 'infoDetails']);
    Route::post('/cancel_or_return', [StockTransferController::class, 'cancelOrReturn']);
});


