<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Events\IdentityReconciled;
use App\Modules\Platform\Identity\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Close a duplicate account and record which account the person keeps.
 *
 * Nothing is copied between the accounts. IdentityReconciliationService checks
 * that the duplicate has nothing to lose and holds the transaction.
 */
final class ReconcileIdentity
{
    public function __construct(private DeactivateAccount $deactivate, private AuditService $audit) {}

    public function handle(Request $request, Person $kept, Person $duplicate): void
    {
        $this->deactivate->handle($request, $duplicate, AccountStatus::Closed, 'duplicate');
        $this->audit->record($request, 'identity.reconcile', 'user', (string) $kept->id, reasonCode: 'duplicate');
        DB::afterCommit(static fn () => IdentityReconciled::dispatch($kept, $duplicate));
    }
}
