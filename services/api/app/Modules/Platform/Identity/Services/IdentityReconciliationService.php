<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Services;

use App\Modules\Platform\Authorization\Services\AuthorityLock;
use App\Modules\Platform\Identity\Actions\ReconcileIdentity;
use App\Modules\Platform\Identity\Exceptions\IdentityConflictException;
use App\Modules\Platform\Identity\Models\Person;
use App\Modules\Platform\Identity\Policies\PersonPolicy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class IdentityReconciliationService
{
    public function __construct(private PersonPolicy $policy, private IdentityService $identities, private ReconcileIdentity $reconcile) {}

    /**
     * Open accounts with the same name. Only a hint: different people share names.
     *
     * @return Collection<int, Person>
     */
    public function possibleDuplicates(Person $person): Collection
    {
        return Person::query()->whereKeyNot($person->id)->where('status', '!=', 'closed')
            ->whereRaw('lower(name) = ?', [Str::lower($person->name)])->orderBy('id')->limit(20)->get();
    }

    public function reconcile(Request $request, string $keptId, string $duplicateId): Person
    {
        return DB::transaction(function () use ($request, $keptId, $duplicateId): Person {
            AuthorityLock::acquire(true);
            $people = Person::query()->whereKey([$keptId, $duplicateId])->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $kept = $people->get($keptId) ?? abort(404);
            $duplicate = $people->get($duplicateId) ?? abort(404);
            if ($keptId === $duplicateId) {
                throw new IdentityConflictException('Choose two different accounts.');
            }
            abort_unless($this->policy->reconcile($request->user(), $duplicate), 403);
            if ($kept->status !== 'active' || ! $kept->hasVerifiedEmail() || $duplicate->status === 'closed') {
                throw new IdentityConflictException('Keep an active, verified account and close an open one.');
            }
            // Health records, memberships and roles never move automatically.
            if ($this->identities->isPatient($duplicate) || $this->identities->isProfessional($duplicate)
                || $duplicate->memberships()->whereIn('status', ['active', 'suspended'])->exists() || $duplicate->roles()->exists()) {
                throw new IdentityConflictException('The duplicate still has a patient or professional profile, a membership or a role.');
            }
            $this->reconcile->handle($request, $kept, $duplicate);

            return $kept;
        });
    }
}
