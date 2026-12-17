<?php

declare(strict_types=1);

use App\Modules\Finance\Billing\Controllers\BillingAccountController;
use App\Modules\Finance\Invoicing\Controllers\InvoiceController;
use App\Modules\Finance\Payments\Controllers\PaymentController;
use App\Modules\Finance\Receivables\Controllers\ReceivablesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('finance')->whereUuid('id')->group(function (): void {
    Route::get('/billing', [BillingAccountController::class, 'index']);
    Route::get('/billing/{id}', [BillingAccountController::class, 'show']);
    Route::post('/billing', [BillingAccountController::class, 'store'])->middleware('transactional');

    Route::get('/invoicing', [InvoiceController::class, 'index']);
    Route::get('/invoicing/{id}', [InvoiceController::class, 'show']);
    Route::post('/invoicing', [InvoiceController::class, 'store'])->middleware('transactional');

    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
    Route::post('/payments/intents', [PaymentController::class, 'createIntent'])->middleware('transactional');

    // A receivable is money owed, read from the invoices and their payments.
    Route::get('/receivables', [ReceivablesController::class, 'index']);
    Route::get('/receivables/{id}', [ReceivablesController::class, 'show']);
});
