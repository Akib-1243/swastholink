<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Queries;

use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Published offerings of reviewed providers, plus every offering of the user's own workspaces. */
final class TestOfferingQuery
{
    public const array DETAILS = ['test', 'facility', 'workspace.organization.healthcareOrganization'];

    public function __construct(private ProviderWorkspaceQuery $providers) {}

    /**
     * @param  array{workspaceId?: string|null, testId?: string|null, publicationStatus?: string|null}  $filters
     * @return LengthAwarePaginator<int, TestOffering>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['testId'] ?? null, fn ($q, $id) => $q->where('test_id', $id))
            ->when($filters['publicationStatus'] ?? null, fn ($q, $status) => $q->where('publication_status', $status))
            ->orderBy('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<TestOffering>
     */
    public function visibleTo(User $user): Builder
    {
        return TestOffering::query()->with(self::DETAILS)->where(fn ($q) => $q
            ->whereIn('id', $this->published()->select('id'))
            ->orWhereHas('workspace.memberships', fn ($m) => $m->where('user_id', $user->id)->eligible()));
    }

    /**
     * Checked against the provider's standing and the place's status today, so losing either hides the offering at once.
     *
     * @return Builder<TestOffering>
     */
    public function published(): Builder
    {
        return TestOffering::query()->where('publication_status', 'published')->whereNull('platform_suspended_at')
            ->whereIn('workspace_id', $this->providers->reviewed()->select('id'))
            ->where(fn ($q) => $q->whereNull('facility_id')->orWhereHas('facility', fn ($f) => $f->where('status', 'active')))
            ->whereHas('test', fn ($t) => $t->where('status', 'active'));
    }
}
