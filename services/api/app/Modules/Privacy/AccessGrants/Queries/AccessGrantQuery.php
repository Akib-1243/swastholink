<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Queries\ConsentQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Who can open records now: the consents that are active today. Requests and past consents stay in ConsentManagement. */
final class AccessGrantQuery
{
    public function __construct(private ConsentQuery $consents) {}

    /**
     * @param  array{patientId?: string|null}  $filters
     * @return LengthAwarePaginator<int, Consent>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Consent>
     */
    public function visibleTo(User $user): Builder
    {
        return $this->consents->visibleTo($user)->unexpired()->where('consent_grants.valid_from', '<=', now());
    }
}
