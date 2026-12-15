<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Queries;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Consents the user gave as a patient, or received as a provider. */
final class ConsentQuery
{
    public function __construct(private ProviderAccess $providers) {}

    /**
     * @param  array{patientId?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, Consent>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $status = $filters['status'] ?? null;

        return $this->visibleTo($user)
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->when($status !== null, fn ($q) => match ($status) {
                ConsentStatus::Active->value => $q->unexpired(),
                ConsentStatus::Expired->value => $q->where('status', ConsentStatus::Active)->where('valid_until', '<=', now()),
                default => $q->where('status', $status),
            })
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Consent>
     */
    public function visibleTo(User $user): Builder
    {
        $licensed = $this->providers->professional($user) !== null;

        return Consent::query()->with(['patient', 'recipientUser.professional', 'recipientWorkspace', 'scopes'])->where(fn ($q) => $q
            ->whereHas('patient', fn ($p) => $p->where('user_id', $user->id))
            ->orWhereIn('recipient_workspace_id', $this->providers->workspaceIds($user))
            ->when($licensed, fn ($direct) => $direct->orWhere('recipient_user_id', $user->id)));
    }
}
