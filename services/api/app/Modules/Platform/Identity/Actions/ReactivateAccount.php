<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Events\AccountReactivated;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Let a suspended account sign in again. Ended sessions stay ended.
 *
 * AccountService checks the actor and holds the transaction.
 */
final class ReactivateAccount
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, User $user, string $reason): void
    {
        $user->status = AccountStatus::Active->value;
        $user->save();
        $this->audit->record($request, 'account.restore', 'user', (string) $user->id, reasonCode: $reason);
        DB::afterCommit(static fn () => AccountReactivated::dispatch($user));
    }
}
