<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Queries;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The user's own places of work, and everyone's in the workspaces whose members they manage. */
final class ProfessionalPracticeQuery
{
    public const array DETAILS = ['professional', 'workspace', 'facility', 'department'];

    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @param  array{workspaceId?: string|null, professionalId?: string|null, facilityId?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, ProfessionalAffiliation>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['professionalId'] ?? null, fn ($q, $id) => $q->where('professional_id', $id))
            ->when($filters['facilityId'] ?? null, fn ($q, $id) => $q->where('facility_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<ProfessionalAffiliation>
     */
    public function visibleTo(User $user): Builder
    {
        return ProfessionalAffiliation::query()->with(self::DETAILS)->where(fn ($q) => $q
            ->whereHas('professional', fn ($p) => $p->where('user_id', $user->id))
            ->orWhereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'membership.manage')));
    }
}
