<?php

declare(strict_types=1);

use App\Modules\SupplyChain\Batches\Controllers\ProductBatchController;
use App\Modules\SupplyChain\Inventory\Controllers\StockCountController;
use App\Modules\SupplyChain\Inventory\Controllers\StockMovementController;
use App\Modules\SupplyChain\ProductCatalog\Controllers\ProductController;
use App\Modules\SupplyChain\Procurement\Controllers\ProcurementCaseController;
use App\Modules\SupplyChain\PurchaseOrders\Controllers\PurchaseOrderController;
use App\Modules\SupplyChain\Requisitions\Controllers\RequisitionController;
use App\Modules\SupplyChain\Suppliers\Controllers\SupplierController;
use App\Modules\SupplyChain\Warehouses\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::prefix('supply-chain')->middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid(['id', 'countId'])->group(function (): void {
    Route::get('/product-catalog', [ProductController::class, 'index']);
    Route::get('/product-catalog/{id}', [ProductController::class, 'show']);
    Route::post('/product-catalog', [ProductController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/product-catalog/{id}', [ProductController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/warehouses', [WarehouseController::class, 'index']);
    Route::get('/warehouses/{id}', [WarehouseController::class, 'show']);
    Route::post('/warehouses', [WarehouseController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/warehouses/{id}', [WarehouseController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/batches', [ProductBatchController::class, 'index']);
    Route::get('/batches/{id}', [ProductBatchController::class, 'show']);
    Route::post('/batches', [ProductBatchController::class, 'store'])->middleware('transactional');
    Route::post('/batches/{id}/quarantine', [ProductBatchController::class, 'quarantine'])->middleware('transactional');
    Route::post('/batches/{id}/release', [ProductBatchController::class, 'release'])->middleware('transactional');

    Route::get('/inventory', [StockMovementController::class, 'index']);
    Route::post('/inventory', [StockMovementController::class, 'store'])->middleware('transactional');
    Route::get('/inventory/counts', [StockCountController::class, 'index']);
    Route::post('/inventory/counts', [StockCountController::class, 'store'])->middleware('transactional');
    Route::post('/inventory/counts/{countId}/submit', [StockCountController::class, 'submit'])->middleware('transactional');
    Route::post('/inventory/counts/{countId}/approve', [StockCountController::class, 'approve'])->middleware('transactional');
    Route::post('/inventory/counts/{countId}/cancel', [StockCountController::class, 'cancel'])->middleware('transactional');
    Route::get('/inventory/{id}', [StockMovementController::class, 'show']);

    // A requisition is raised, then decided by someone other than its author.
    Route::post('/requisitions/{id}/submit', [RequisitionController::class, 'submit'])->middleware('transactional');
    Route::post('/requisitions/{id}/approve', [RequisitionController::class, 'approve'])->middleware('transactional');
    Route::post('/requisitions/{id}/decline', [RequisitionController::class, 'decline'])->middleware('transactional');
    Route::post('/requisitions/{id}/cancel', [RequisitionController::class, 'cancel'])->middleware('transactional');

    Route::post('/purchase-orders/{id}/approve', [PurchaseOrderController::class, 'approve'])->middleware('transactional');
    Route::post('/purchase-orders/{id}/send', [PurchaseOrderController::class, 'send'])->middleware('transactional');
    Route::post('/purchase-orders/{id}/cancel', [PurchaseOrderController::class, 'cancel'])->middleware('transactional');

    Route::post('/suppliers/{id}/approve', [SupplierController::class, 'approve'])->middleware('transactional');
    Route::post('/suppliers/{id}/suspend', [SupplierController::class, 'suspend'])->middleware('transactional');

    Route::post('/procurement/{id}/complete', [ProcurementCaseController::class, 'complete'])->middleware('transactional');
    Route::post('/procurement/{id}/cancel', [ProcurementCaseController::class, 'cancel'])->middleware('transactional');
});
