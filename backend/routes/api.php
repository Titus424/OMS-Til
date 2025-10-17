<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ExportController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/action', [OrderController::class, 'action']);

    Route::post('/admin/orders/{order}/reassign', [AdminController::class, 'reassign']);
    Route::get('/admin/staff', [AdminController::class, 'staff']);

    Route::get('/reports/staff-performance', [ReportController::class, 'staffPerformance']);
    Route::get('/exports/orders.csv', [ExportController::class, 'ordersCsv']);
    Route::get('/exports/orders.pdf', [ExportController::class, 'ordersPdf']);
});
