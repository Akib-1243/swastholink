<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Queries;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\Providers\Enums\PublicationStatus;
use App\Modules\HealthcareNetwork\Providers\Models\ProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Policies\ProviderProfilePolicy;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Published profiles of reviewed workspaces, plus every profile the user works with. */
final class ProviderProfileQuery
{
    public function __construct(
        private ProviderWorkspaceQuery $workspaces,
        private CapabilityResolver $capabilities,
        private ProviderProfilePolicy $policy,
    ) {}

    /**
     * @param  array{search?: string|null, workspaceId?: string|null, publicationStatus?: string|null}  $filters
     * @return LengthAwarePaginator<int, ProviderProfile>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['publicationStatus'] ?? null, fn ($q, $status) => $q->where('publication_status', $status));
        SearchTerm::apply($query, ['public_name'], $filters['search'] ?? null);

        return $query->orderBy('public_name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<ProviderProfile>
     */
    public function visibleTo(User $user): Builder
    {
        if ($this->policy->suspend($user)) {
            return ProviderProfile::query();
        }

        return ProviderProfile::query()->where(fn ($q) => $q
            ->whereIn('id', $this->published()->select('id'))
            ->orWhereIn('workspace_id', $this->capabilities->workspaceIdsWith($user, 'workspace.read')));
    }

    /**
     * Checked on every read, so a workspace that loses its review disappears at once.
     *
     * @return Builder<ProviderProfile>
     */
    public function published(): Builder
    {
        return ProviderProfile::query()->where('publication_status', PublicationStatus::Published)
            ->whereIn('workspace_id', $this->workspaces->reviewed()->select('id'));
    }
}
