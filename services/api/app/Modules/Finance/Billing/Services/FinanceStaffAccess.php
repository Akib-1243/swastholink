<?php

declare(strict_types=1);

namespace App\Modules\Finance\Billing\Services;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * The billing records a workspace's managers keep.
 *
 * A billing account belongs to a patient and a workspace. The patient reads it
 * through their own services; the managers of the workspace (workspace.manage)
 * close it, issue and void its invoices and cancel its pending payments. A
 * record outside the actor's workspaces is reported as not found.
 */
final class FinanceStaffAccess
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @return list<string>
     */
    public function managedWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    public function account(User $actor, string $id): BillingAccount
    {
        return BillingAccount::query()->whereIn('workspace_id', $this->managedWorkspaceIds($actor))->findOrFail($id);
    }

    public function invoice(User $actor, string $id): Invoice
    {
        return Invoice::query()->whereIn('billing_account_id', BillingAccount::query()
            ->whereIn('workspace_id', $this->managedWorkspaceIds($actor))->select('id'))->findOrFail($id);
    }

    /** A payment towards an invoice the actor's workspaces keep, or null. */
    public function findPayment(User $actor, string $id): ?Payment
    {
        return Payment::query()->whereIn('invoice_id', Invoice::query()->whereIn('billing_account_id', BillingAccount::query()
            ->whereIn('workspace_id', $this->managedWorkspaceIds($actor))->select('id'))->select('id'))->find($id);
    }

    /** The workspace that keeps an invoice. */
    public function workspaceOf(Invoice $invoice): ?string
    {
        return BillingAccount::query()->whereKey($invoice->billing_account_id)->value('workspace_id');
    }
}
