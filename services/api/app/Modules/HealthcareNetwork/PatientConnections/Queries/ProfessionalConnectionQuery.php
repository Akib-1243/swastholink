<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Queries;

use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Connections in which the user is the patient or acts for the provider. */
final class ProfessionalConnectionQuery
{
    public function __construct(private ProviderAccess $providers) {}

    /**
     * @param  array{patientId?: string|null, workspaceId?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, Connection>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Connection>
     */
    public function visibleTo(User $user): Builder
    {
        return Connection::query()->with(['patient', 'professional', 'workspace'])->where(fn ($q) => $q
            ->whereHas('patient', fn ($p) => $p->where('user_id', $user->id))
            ->orWhereIn('id', $this->forProvider($user)->select('id')));
    }

    /**
     * @return Builder<Connection>
     */
    public function forProvider(User $user): Builder
    {
        return Connection::query()->where(fn ($q) => $q
            ->whereIn('workspace_id', $this->providers->workspaceIds($user))
            ->orWhereIn('professional_id', array_filter([$this->providers->professional($user)?->id])));
    }
}
