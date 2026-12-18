<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Requests;

use App\Modules\HealthcareAccess\Discovery\Services\HealthcareDiscoveryService;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Shared\Support\SearchTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Filters for public lists. Open to everyone, so every value is checked against a fixed list or length. */
final class DiscoveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'sort' => ['sometimes', 'nullable', 'in:name,-name,soonest'],
            'available' => ['sometimes', 'nullable', 'in:today,week'],
            'category' => ['sometimes', 'nullable', Rule::in(HealthcareDiscoveryService::CATEGORIES)],
            'profession' => ['sometimes', 'nullable', Rule::in(Professional::PROFESSIONS)],
            'specialty' => ['sometimes', 'nullable', 'string', 'max:150'],
            'organizationType' => ['sometimes', 'nullable', Rule::in(HealthcareOrganization::types())],
            'district' => ['sometimes', 'nullable', 'string', 'max:100'],
        ];
    }

    public function text(string $field): ?string
    {
        $value = $this->validated($field);

        return is_string($value) ? $value : null;
    }

    public function descending(): bool
    {
        return $this->text('sort') === '-name';
    }

    /**
     * Searches and sorts by the column that holds the public name.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  literal-string  $name
     * @return Builder<TModel>
     */
    public function searchAndSort(Builder $query, string $name): Builder
    {
        return $this->search($query, $name)->orderBy($name, $this->descending() ? 'desc' : 'asc')->orderBy($query->qualifyColumn('id'));
    }

    /**
     * Applies the search term only, for a list that sorts in its own way.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  literal-string  $name
     * @return Builder<TModel>
     */
    public function search(Builder $query, string $name): Builder
    {
        SearchTerm::apply($query, [$name], $this->text('q'));

        return $query;
    }
}
