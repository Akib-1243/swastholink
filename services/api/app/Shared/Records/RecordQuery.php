<?php

declare(strict_types=1);

namespace App\Shared\Records;

use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * The records of one module that a user may see, and the filters a list takes.
 *
 * @template TModel of Model
 */
abstract class RecordQuery
{
    /**
     * Filters a list may use: request name => column. Every one is an exact match.
     *
     * @var array<string, string>
     */
    protected const array FILTERS = [];

    /** A text column the `search` filter looks in, if the records have one. */
    protected const ?string SEARCH = null;

    /**
     * @param  RecordPolicy<TModel>  $policy
     */
    public function __construct(protected RecordPolicy $policy) {}

    /**
     * @return class-string<TModel>
     */
    abstract protected function model(): string;

    /**
     * @return Builder<TModel>
     */
    public function visibleTo(User $actor): Builder
    {
        $model = $this->model();

        return $this->policy->readable($model::query(), $actor);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $model = new ($this->model());
        $rules = array_map(fn (string $column): array => ['sometimes', 'nullable', 'string', 'max:190'], static::FILTERS);
        $status = $model->getCasts()['status'] ?? null;
        $rules['status'] = $status !== null && enum_exists($status) ? ['sometimes', 'nullable', Rule::enum($status)] : ['prohibited'];
        $rules['search'] = static::SEARCH === null ? ['prohibited'] : ['sometimes', 'nullable', 'string', 'max:100'];

        return $rules;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, TModel>
     */
    public function paginate(User $actor, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($actor);
        $table = $query->getModel()->getTable();
        foreach (static::FILTERS as $name => $column) {
            $query->when($filters[$name] ?? null, fn (Builder $q, mixed $value) => $q->where("{$table}.{$column}", $value));
        }

        if (static::SEARCH !== null) {
            SearchTerm::apply($query, ["{$table}.".static::SEARCH], $filters['search'] ?? null);
        }

        return $query
            ->when($filters['status'] ?? null, fn (Builder $q, mixed $status) => $q->where("{$table}.status", $status))
            ->orderByDesc("{$table}.created_at")->orderBy("{$table}.id")
            ->paginate($perPage);
    }
}
