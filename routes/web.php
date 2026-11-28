<?php

use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

// Redirect home URL directly to the Warehouse Dashboard
Route::get('/', function () {
    return redirect()->route('warehouse.index');
});

// All Warehouse Inventory routes grouped under "/warehouse"
Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/', [WarehouseController::class, 'index'])->name('index');
    Route::get('/create', [WarehouseController::class, 'create'])->name('create');
    Route::post('/', [WarehouseController::class, 'store'])->name('store');
    Route::get('/export', [WarehouseController::class, 'exportCsv'])->name('export');
    Route::get('/{id}/edit', [WarehouseController::class, 'edit'])->name('edit');
    Route::put('/{id}', [WarehouseController::class, 'update'])->name('update');
    Route::patch('/{id}/stock', [WarehouseController::class, 'adjustStock'])->name('stock');
    Route::delete('/{id}', [WarehouseController::class, 'destroy'])->name('destroy');
});
