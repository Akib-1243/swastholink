<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Queries;

use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * All organizations, for platform administrators. The caller checks access first.
 */
final class OrganizationDirectoryQuery
{
    /**
     * @return LengthAwarePaginator<int, Organization>
     */
    public function paginate(?string $search, ?string $status, int $perPage): LengthAwarePaginator
    {
        $query = $this->withSummary()->when($status, fn ($q) => $q->where('status', $status));
        SearchTerm::apply($query, ['name', 'slug'], $search);

        return $query->orderBy('name')->orderBy('id')->paginate($perPage);
    }

    public function find(string $id): Organization
    {
        return $this->withSummary()
            ->with(['workspaces' => fn ($q) => $q->orderBy('name')->orderBy('id')])
            ->findOrFail($id);
    }

    /**
     * @return Builder<Organization>
     */
    private function withSummary(): Builder
    {
        return Organization::query()
            ->with('healthcareOrganization')
            ->withCount('workspaces')
            ->addSelect(['verification_status' => VerificationRequest::query()->select('status')
                ->whereColumn('organization_id', 'organizations.id')
                ->orderByDesc('created_at')->orderByDesc('id')->limit(1)]);
    }
}
