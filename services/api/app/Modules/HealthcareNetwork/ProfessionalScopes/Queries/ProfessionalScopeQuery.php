<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Queries;

use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Models\ProfessionalScope;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Policies\ProfessionalScopePolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Professionals see their own scopes; reviewers see all of them. */
final class ProfessionalScopeQuery
{
    public function __construct(private ProfessionalScopePolicy $policy) {}

    /**
     * @param  array{professionalId?: string|null, scopeCode?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, ProfessionalScope>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $status = $filters['status'] ?? null;

        return $this->visibleTo($user)
            ->when($filters['professionalId'] ?? null, fn ($q, $id) => $q->where('professional_id', $id))
            ->when($filters['scopeCode'] ?? null, fn ($q, $code) => $q->where('scope_code', $code))
            ->when($status !== null, fn ($q) => match ($status) {
                ProfessionalScopeStatus::Approved->value => $q->where('status', $status)->where(fn ($live) => $live->whereNull('valid_until')->orWhere('valid_until', '>', now())),
                ProfessionalScopeStatus::Expired->value => $q->where(fn ($over) => $over->where('status', $status)
                    ->orWhere(fn ($late) => $late->where('status', ProfessionalScopeStatus::Approved)->where('valid_until', '<=', now()))),
                default => $q->where('status', $status),
            })
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<ProfessionalScope>
     */
    public function visibleTo(User $user): Builder
    {
        return ProfessionalScope::query()->with(['professional', 'specialty'])
            ->when(! $this->policy->review($user), fn ($q) => $q->whereHas('professional', fn ($p) => $p->where('user_id', $user->id)));
    }
}
