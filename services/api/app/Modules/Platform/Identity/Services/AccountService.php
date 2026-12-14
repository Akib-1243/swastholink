<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Services;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\AuthorityLock;
use App\Modules\Platform\Authorization\Services\ContinuityGuard;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Events\AccountDeactivated;
use App\Modules\Platform\Identity\Events\AccountReactivated;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Policies\AccountPolicy;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AccountService
{
    public function __construct(private AccountPolicy $policy, private AuditService $audit, private ContinuityGuard $guard) {}

    public function initialize(string $name, string $email, string $password): User
    {
        try {
            return DB::transaction(fn (): User => User::query()->create([
                'name' => trim($name), 'email' => Str::lower(trim($email)), 'password' => Hash::make($password),
            ]));
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => ['The email has already been taken.']]);
        }
    }

    public function transition(Request $request, int $id, AccountStatus $next, string $reason): User
    {
        return DB::transaction(function () use ($request, $id, $next, $reason): User {
            AuthorityLock::acquire(true);
            $user = User::query()->lockForUpdate()->findOrFail($id);
            abort_unless($request->user() instanceof User && $this->policy->manage($request->user(), $user), 403);
            $required = $next === AccountStatus::Active ? AccountStatus::Suspended : AccountStatus::Active;
            abort_unless($user->status === $required->value, 409);
            if ($next !== AccountStatus::Active) {
                $this->guard->account($user);
                InvitationService::cancel(null, $id);
                $user->session_epoch++;
                $user->pending_email = null;
                $user->email_change_digest = null;
                $user->email_change_expires_at = null;
                Password::broker()->deleteToken($user);
                DB::table('sessions')->where('user_id', $id)->delete();
            }
            $user->status = $next->value;
            $user->save();
            match ($next) {
                AccountStatus::Suspended => $this->audit->record($request, 'account.suspend', 'user', (string) $id, reasonCode: $reason),
                AccountStatus::Active => $this->audit->record($request, 'account.restore', 'user', (string) $id, reasonCode: $reason),
                AccountStatus::Closed => $this->audit->record($request, 'account.close', 'user', (string) $id, reasonCode: $reason),
            };
            DB::afterCommit(static function () use ($next, $user, $reason): void {
                if ($next === AccountStatus::Active) {
                    AccountReactivated::dispatch($user);
                } else {
                    AccountDeactivated::dispatch($user, $reason);
                }
            });

            return $user;
        });
    }
}
