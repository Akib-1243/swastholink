<?php

declare(strict_types=1);

namespace App\Modules\Analytics\BusinessAnalytics\Queries;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Money and demand of a workspace: invoices, payments and bookings.
 * Read from the operational tables when asked; nothing is stored.
 */
final class BusinessAnalyticsQuery
{
    /**
     * @return array<string, mixed>
     */
    public function summary(string $workspaceId, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $invoices = DB::table('invoices')->join('billing_accounts', 'billing_accounts.id', '=', 'invoices.billing_account_id')
            ->where('billing_accounts.workspace_id', $workspaceId)->whereBetween('invoices.issued_at', [$from, $to])->where('invoices.status', '!=', 'voided');
        $payments = DB::table('payments')->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->join('billing_accounts', 'billing_accounts.id', '=', 'invoices.billing_account_id')
            ->where('billing_accounts.workspace_id', $workspaceId)->where('payments.status', 'succeeded')->whereBetween('payments.paid_at', [$from, $to]);
        $outstanding = DB::table('invoices')->join('billing_accounts', 'billing_accounts.id', '=', 'invoices.billing_account_id')
            ->where('billing_accounts.workspace_id', $workspaceId)->whereIn('invoices.status', ['issued', 'part_paid']);
        $byCurrency = fn ($query, string $currency, string $sum): array => $query->groupBy($currency)->selectRaw("$currency as currency, sum($sum) as amount")->get()
            ->map(fn (object $row): array => ['currency' => $row->currency, 'amountMinor' => (int) $row->amount])->all();
        $bookings = DB::table('bookings')->where('workspace_id', $workspaceId)->whereBetween('created_at', [$from, $to]);

        return [
            'invoicesIssued' => (clone $invoices)->count(),
            'invoicedMinor' => $byCurrency(clone $invoices, 'invoices.currency', 'invoices.total_minor'),
            'collectedMinor' => $byCurrency(clone $payments, 'payments.currency', 'payments.amount_minor'),
            'outstandingMinor' => $byCurrency(clone $outstanding, 'invoices.currency', 'invoices.total_minor - invoices.amount_paid_minor'),
            'bookings' => (clone $bookings)->count(),
            'bookingsCancelled' => (clone $bookings)->where('status', 'cancelled')->count(),
        ];
    }
}
