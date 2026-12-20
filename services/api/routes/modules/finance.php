<?php

declare(strict_types=1);

use App\Modules\Finance\Accounting\Controllers\LedgerAccountController;
use App\Modules\Finance\Billing\Controllers\BillingAccountController;
use App\Modules\Finance\Charges\Controllers\ChargeController;
use App\Modules\Finance\Claims\Controllers\ClaimController;
use App\Modules\Finance\Commissions\Controllers\CommissionController;
use App\Modules\Finance\Compensation\Controllers\CompensationEntryController;
use App\Modules\Finance\Coverage\Controllers\InsuranceCoverageController;
use App\Modules\Finance\Estimates\Controllers\EstimateController;
use App\Modules\Finance\FinancialReconciliation\Controllers\FinancialReconciliationController;
use App\Modules\Finance\FinancialReporting\Controllers\FinancialReportRunController;
use App\Modules\Finance\Insurance\Controllers\InsurerController;
use App\Modules\Finance\Invoicing\Controllers\InvoiceController;
use App\Modules\Finance\Ledgers\Controllers\JournalEntryController;
use App\Modules\Finance\Payables\Controllers\PayableController;
use App\Modules\Finance\Payments\Controllers\PaymentController;
use App\Modules\Finance\Receivables\Controllers\ReceivablesController;
use App\Modules\Finance\Refunds\Controllers\RefundController;
use App\Modules\Finance\Reimbursements\Controllers\ReimbursementController;
use App\Modules\Finance\ServicePricing\Controllers\ServicePriceController;
use App\Modules\Finance\Settlements\Controllers\SettlementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('finance')->whereUuid('id')->group(function (): void {
    Route::get('/billing', [BillingAccountController::class, 'index']);
    Route::get('/billing/{id}', [BillingAccountController::class, 'show']);
    Route::post('/billing', [BillingAccountController::class, 'store'])->middleware('transactional');
    Route::post('/billing/{id}/close', [BillingAccountController::class, 'close'])->middleware('transactional');

    Route::get('/invoicing', [InvoiceController::class, 'index']);
    Route::get('/invoicing/{id}', [InvoiceController::class, 'show']);
    Route::post('/invoicing', [InvoiceController::class, 'store'])->middleware('transactional');
    Route::post('/invoicing/{id}/issue', [InvoiceController::class, 'issue'])->middleware('transactional');
    Route::post('/invoicing/{id}/void', [InvoiceController::class, 'void'])->middleware('transactional');

    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
    Route::post('/payments/intents', [PaymentController::class, 'createIntent'])->middleware('transactional');
    Route::post('/payments/{id}/cancel', [PaymentController::class, 'cancel'])->middleware('transactional');

    // A receivable is money owed, read from the invoices and their payments.
    Route::get('/receivables', [ReceivablesController::class, 'index']);
    Route::get('/receivables/{id}', [ReceivablesController::class, 'show']);
    Route::post('/receivables', [ReceivablesController::class, 'store'])->middleware('transactional');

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

// Claims: claims.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/claims')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ClaimController::class, 'index']);
        Route::get('/{id}', [ClaimController::class, 'show']);
        Route::post('/', [ClaimController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/submit', [ClaimController::class, 'submit'])->middleware('transactional');
        Route::post('/{id}/review', [ClaimController::class, 'review'])->middleware('transactional');
    });

// Commissions: commissions.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/commissions')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [CommissionController::class, 'index']);
        Route::get('/{id}', [CommissionController::class, 'show']);
        Route::post('/', [CommissionController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/settle', [CommissionController::class, 'settle'])->middleware('transactional');
        Route::post('/{id}/reverse', [CommissionController::class, 'reverse'])->middleware('transactional');
    });

// Compensation: compensation.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/compensation')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [CompensationEntryController::class, 'index']);
        Route::get('/{id}', [CompensationEntryController::class, 'show']);
        Route::post('/', [CompensationEntryController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/approve', [CompensationEntryController::class, 'approve'])->middleware('transactional');
        Route::post('/{id}/pay', [CompensationEntryController::class, 'pay'])->middleware('transactional');
        Route::post('/{id}/cancel', [CompensationEntryController::class, 'cancel'])->middleware('transactional');
    });

// Coverage: coverage.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/coverage')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [InsuranceCoverageController::class, 'index']);
        Route::get('/{id}', [InsuranceCoverageController::class, 'show']);
        Route::post('/', [InsuranceCoverageController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [InsuranceCoverageController::class, 'update'])->middleware('transactional');
    });

// FinancialReporting: financial reporting.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/financial-reporting')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FinancialReportRunController::class, 'index']);
        Route::get('/{id}', [FinancialReportRunController::class, 'show']);
        Route::post('/', [FinancialReportRunController::class, 'store'])->middleware('transactional');
    });

// Insurance: insurance.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/insurance')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [InsurerController::class, 'index']);
        Route::get('/{id}', [InsurerController::class, 'show']);
        Route::post('/', [InsurerController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [InsurerController::class, 'update'])->middleware('transactional');
    });

// Refunds: refunds.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/refunds')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [RefundController::class, 'index']);
        Route::get('/{id}', [RefundController::class, 'show']);
        Route::post('/', [RefundController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/approve', [RefundController::class, 'approve'])->middleware('transactional');
        Route::post('/{id}/decline', [RefundController::class, 'decline'])->middleware('transactional');
        Route::post('/{id}/complete', [RefundController::class, 'complete'])->middleware('transactional');
    });

// Reimbursements: reimbursements.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/reimbursements')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ReimbursementController::class, 'index']);
        Route::get('/{id}', [ReimbursementController::class, 'show']);
        Route::post('/', [ReimbursementController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/receive', [ReimbursementController::class, 'receive'])->middleware('transactional');
        Route::post('/{id}/cancel', [ReimbursementController::class, 'cancel'])->middleware('transactional');
    });

// ServicePricing: service pricing.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/service-pricing')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ServicePriceController::class, 'index']);
        Route::get('/{id}', [ServicePriceController::class, 'show']);
        Route::post('/', [ServicePriceController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ServicePriceController::class, 'update'])->middleware('transactional');
    });

// Accounting: accounting.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/accounting')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [LedgerAccountController::class, 'index']);
        Route::get('/{id}', [LedgerAccountController::class, 'show']);
        Route::post('/', [LedgerAccountController::class, 'store'])->middleware('transactional');
    });

// Charges: charges.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/charges')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ChargeController::class, 'index']);
        Route::get('/{id}', [ChargeController::class, 'show']);
        Route::post('/', [ChargeController::class, 'store'])->middleware('transactional');
    });

// Estimates: estimates.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/estimates')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [EstimateController::class, 'index']);
        Route::get('/{id}', [EstimateController::class, 'show']);
        Route::post('/', [EstimateController::class, 'store'])->middleware('transactional');
    });

// FinancialReconciliation: financial reconciliation.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/financial-reconciliation')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FinancialReconciliationController::class, 'index']);
        Route::get('/{id}', [FinancialReconciliationController::class, 'show']);
        Route::post('/', [FinancialReconciliationController::class, 'store'])->middleware('transactional');
    });

// Ledgers: ledgers.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/ledgers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [JournalEntryController::class, 'index']);
        Route::get('/{id}', [JournalEntryController::class, 'show']);
        Route::post('/', [JournalEntryController::class, 'store'])->middleware('transactional');
    });

// Payables: payables.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/payables')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [PayableController::class, 'index']);
        Route::get('/{id}', [PayableController::class, 'show']);
        Route::post('/', [PayableController::class, 'store'])->middleware('transactional');
    });

// Settlements: settlements.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('finance/settlements')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [SettlementController::class, 'index']);
        Route::get('/{id}', [SettlementController::class, 'show']);
        Route::post('/', [SettlementController::class, 'store'])->middleware('transactional');
    });
