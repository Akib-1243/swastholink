<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Actions;

use App\Modules\Finance\Billing\Services\FinanceStaffAccess;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * A receivable is not stored on its own: it is an issued invoice with money
 * still owed and a date it is due by. Recording one sets that date, which a
 * manager of the workspace that keeps the invoice may do.
 */
final class CreateReceivable
{
    public function __construct(private FinanceStaffAccess $staff) {}

    public function handle(User $actor, string $invoiceId, string $dueAt, int $version): Invoice
    {
        $invoice = $this->staff->invoice($actor, $invoiceId);
        abort_unless(in_array($invoice->status, ['issued', 'part_paid', 'partially_paid'], true), 409, 'Only an issued invoice that is not settled can be owed.');
        $due = Carbon::parse($dueAt)->utc();
        abort_if($invoice->issued_at !== null && $due->lt($invoice->issued_at), 422, 'The due date cannot be before the invoice was issued.');
        $invoice->changeAtVersion($version, ['due_at' => $due]);

        return $invoice->refresh();
    }
}
