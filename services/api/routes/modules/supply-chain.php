<?php

declare(strict_types=1);

use App\Modules\SupplyChain\Batches\Controllers\ProductBatchController;
use App\Modules\SupplyChain\Distribution\Controllers\DistributionOrderController;
use App\Modules\SupplyChain\Inventory\Controllers\StockCountController;
use App\Modules\SupplyChain\Inventory\Controllers\StockMovementController;
use App\Modules\SupplyChain\Procurement\Controllers\ProcurementCaseController;
use App\Modules\SupplyChain\ProductCatalog\Controllers\ProductController;
use App\Modules\SupplyChain\PurchaseOrders\Controllers\PurchaseOrderController;
use App\Modules\SupplyChain\Recalls\Controllers\ProductRecallController;
use App\Modules\SupplyChain\Receiving\Controllers\ReceiptController;
use App\Modules\SupplyChain\Requisitions\Controllers\RequisitionController;
use App\Modules\SupplyChain\Returns\Controllers\StockReturnController;
use App\Modules\SupplyChain\StockTransfers\Controllers\StockTransferController;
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

// Distribution: distribution.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/distribution')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [DistributionOrderController::class, 'index']);
        Route::get('/{id}', [DistributionOrderController::class, 'show']);
        Route::post('/', [DistributionOrderController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/approve', [DistributionOrderController::class, 'approve'])->middleware('transactional');
        Route::post('/{id}/dispatch', [DistributionOrderController::class, 'dispatch'])->middleware('transactional');
        Route::post('/{id}/deliver', [DistributionOrderController::class, 'deliver'])->middleware('transactional');
        Route::post('/{id}/cancel', [DistributionOrderController::class, 'cancel'])->middleware('transactional');
    });

// Receiving: receiving.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/receiving')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ReceiptController::class, 'index']);
        Route::get('/{id}', [ReceiptController::class, 'show']);
        Route::post('/', [ReceiptController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/accept', [ReceiptController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/reject', [ReceiptController::class, 'reject'])->middleware('transactional');
    });

// Returns: returns.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/returns')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [StockReturnController::class, 'index']);
        Route::get('/{id}', [StockReturnController::class, 'show']);
        Route::post('/', [StockReturnController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/accept', [StockReturnController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/reject', [StockReturnController::class, 'reject'])->middleware('transactional');
        Route::post('/{id}/complete', [StockReturnController::class, 'complete'])->middleware('transactional');
    });

// StockTransfers: stock transfers.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/stock-transfers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [StockTransferController::class, 'index']);
        Route::get('/{id}', [StockTransferController::class, 'show']);
        Route::post('/', [StockTransferController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/send', [StockTransferController::class, 'send'])->middleware('transactional');
        Route::post('/{id}/receive', [StockTransferController::class, 'receive'])->middleware('transactional');
        Route::post('/{id}/cancel', [StockTransferController::class, 'cancel'])->middleware('transactional');
    });

// Procurement: procurement.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/procurement')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ProcurementCaseController::class, 'index']);
        Route::get('/{id}', [ProcurementCaseController::class, 'show']);
        Route::post('/', [ProcurementCaseController::class, 'store'])->middleware('transactional');
    });

// PurchaseOrders: purchase orders.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/purchase-orders')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [PurchaseOrderController::class, 'index']);
        Route::get('/{id}', [PurchaseOrderController::class, 'show']);
        Route::post('/', [PurchaseOrderController::class, 'store'])->middleware('transactional');
    });

// Recalls: recalls.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/recalls')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ProductRecallController::class, 'index']);
        Route::get('/{id}', [ProductRecallController::class, 'show']);
        Route::post('/', [ProductRecallController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/close', [ProductRecallController::class, 'close'])->middleware('transactional');
    });

// Requisitions: requisitions.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/requisitions')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [RequisitionController::class, 'index']);
        Route::get('/{id}', [RequisitionController::class, 'show']);
        Route::post('/', [RequisitionController::class, 'store'])->middleware('transactional');
    });

// Suppliers: suppliers.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('supply-chain/suppliers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [SupplierController::class, 'index']);
        Route::get('/{id}', [SupplierController::class, 'show']);
        Route::post('/', [SupplierController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [SupplierController::class, 'update'])->middleware('transactional');
    });
