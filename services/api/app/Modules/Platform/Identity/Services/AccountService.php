<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Services;

use App\Modules\Platform\Authorization\Services\AuthorityLock;
use App\Modules\Platform\Identity\Actions\DeactivateAccount;
use App\Modules\Platform\Identity\Actions\ReactivateAccount;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Policies\AccountPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class AccountService
{
    public function __construct(
        private AccountPolicy $policy,
        private DeactivateAccount $deactivate,
        private ReactivateAccount $reactivate,
    ) {}

    /**
     * Check who may make the change and whether it is valid, then make it.
     */
    public function transition(Request $request, string $id, AccountStatus $next, string $reason): User
    {
        return DB::transaction(function () use ($request, $id, $next, $reason): User {
            AuthorityLock::acquire(true);
            $user = User::query()->lockForUpdate()->findOrFail($id);
            abort_unless($request->user() instanceof User && $this->policy->manage($request->user(), $user), 403);
            $required = $next === AccountStatus::Active ? AccountStatus::Suspended : AccountStatus::Active;
            abort_unless($user->status === $required->value, 409);
            if ($next === AccountStatus::Active) {
                $this->reactivate->handle($request, $user, $reason);
            } else {
                $this->deactivate->handle($request, $user, $next, $reason);
            }

            return $user;
        });
    }
}
