<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Queries;

use App\Modules\HealthcareNetwork\Professions\Models\Profession;
use App\Modules\HealthcareNetwork\Professions\Policies\ProfessionPolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Catalog\CatalogList;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class ProfessionQuery
{
    public function __construct(private ProfessionPolicy $policy) {}

    /**
     * @return LengthAwarePaginator<int, Profession>
     */
    public function paginate(Request $request, User $user): LengthAwarePaginator
    {
        return CatalogList::page($request, Profession::query(), $this->policy->manage($user));
    }

    public function find(User $user, string $id): Profession
    {
        return CatalogList::find(Profession::query(), $id, $this->policy->manage($user));
    }
}
