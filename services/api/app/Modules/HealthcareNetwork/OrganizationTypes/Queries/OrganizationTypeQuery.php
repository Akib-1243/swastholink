<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Queries;

use App\Modules\HealthcareNetwork\OrganizationTypes\Models\OrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Policies\OrganizationTypePolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Catalog\CatalogList;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class OrganizationTypeQuery
{
    public function __construct(private OrganizationTypePolicy $policy) {}

    /**
     * @return LengthAwarePaginator<int, OrganizationType>
     */
    public function paginate(Request $request, User $user): LengthAwarePaginator
    {
        return CatalogList::page($request, OrganizationType::query(), $this->policy->manage($user));
    }

    public function find(User $user, string $id): OrganizationType
    {
        return CatalogList::find(OrganizationType::query(), $id, $this->policy->manage($user));
    }
}
