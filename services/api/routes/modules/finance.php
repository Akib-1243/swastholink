<?php

declare(strict_types=1);

use App\Modules\Finance\Accounting\Controllers\LedgerAccountController;
use App\Modules\Finance\Billing\Controllers\BillingAccountController;
use App\Modules\Finance\Charges\Controllers\ChargeController;
use App\Modules\Finance\Estimates\Controllers\EstimateController;
use App\Modules\Finance\FinancialReconciliation\Controllers\FinancialReconciliationController;
use App\Modules\Finance\Invoicing\Controllers\InvoiceController;
use App\Modules\Finance\Ledgers\Controllers\JournalEntryController;
use App\Modules\Finance\Payables\Controllers\PayableController;
use App\Modules\Finance\Payments\Controllers\PaymentController;
use App\Modules\Finance\Receivables\Controllers\ReceivablesController;
use App\Modules\Finance\Settlements\Controllers\SettlementController;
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

    Route::post('/payables/{id}/approve', [PayableController::class, 'approve'])->middleware('transactional');
    Route::post('/payables/{id}/pay', [PayableController::class, 'pay'])->middleware('transactional');
    Route::post('/payables/{id}/cancel', [PayableController::class, 'cancel'])->middleware('transactional');

    Route::post('/estimates/{id}/send', [EstimateController::class, 'send'])->middleware('transactional');
    Route::post('/estimates/{id}/accept', [EstimateController::class, 'accept'])->middleware('transactional');
    Route::post('/estimates/{id}/decline', [EstimateController::class, 'decline'])->middleware('transactional');

    // A voided charge needs a reason, so it is a separate body field.
    Route::post('/charges/{id}/void', [ChargeController::class, 'void'])->middleware('transactional');

    Route::post('/settlements/{id}/receive', [SettlementController::class, 'receive'])->middleware('transactional');
    Route::post('/settlements/{id}/reconcile', [SettlementController::class, 'reconcile'])->middleware('transactional');

    Route::post('/accounting/{id}/close', [LedgerAccountController::class, 'close'])->middleware('transactional');

    // Posting is refused unless the entry's lines balance.
    Route::post('/ledgers/{id}/post', [JournalEntryController::class, 'post'])->middleware('transactional');

    Route::post('/financial-reconciliation/{id}/close', [FinancialReconciliationController::class, 'close'])->middleware('transactional');
});
