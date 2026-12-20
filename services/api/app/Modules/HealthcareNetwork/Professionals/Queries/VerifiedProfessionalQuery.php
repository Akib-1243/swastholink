<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Queries;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Professionals with a current, verified credential; plus the user's own profile in any state. */
final class VerifiedProfessionalQuery
{
    /**
     * @param  array{search?: string|null, professionCode?: string|null, specialtyId?: string|null, mine?: bool}  $filters
     * @return LengthAwarePaginator<int, Professional>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)
            ->when($filters['professionCode'] ?? null, fn ($q, $code) => $q->where('profession_code', $code))
            ->when($filters['specialtyId'] ?? null, fn ($q, $id) => $q->whereHas('specialties', fn ($s) => $s->whereKey($id)))
            ->when($filters['mine'] ?? false, fn ($q) => $q->where('user_id', $user->id));
        SearchTerm::apply($query, ['public_name'], $filters['search'] ?? null);

        return $query->orderBy('public_name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Professional>
     */
    public function visibleTo(User $user): Builder
    {
        return $this->withDetails(Professional::query()->where(fn ($q) => $q
            ->where('user_id', $user->id)->orWhereIn('id', $this->published()->select('id'))));
    }

    /**
     * Checked against today's date, so an expired licence hides the profile at once.
     *
     * @return Builder<Professional>
     */
    public function published(): Builder
    {
        return Professional::query()->where('publication_status', 'published')
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->whereHas('credentials', fn ($q) => $q->valid());
    }

    /**
     * @param  Builder<Professional>  $query
     * @return Builder<Professional>
     */
    private function withDetails(Builder $query): Builder
    {
        return $query->with('specialties')->withExists(['credentials as verified' => fn ($q) => $q->valid()]);
    }
}
