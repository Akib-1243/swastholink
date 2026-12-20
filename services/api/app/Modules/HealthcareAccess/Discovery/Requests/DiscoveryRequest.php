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
            'sort' => ['sometimes', 'nullable', 'in:name,-name,soonest,nearest'],
            'available' => ['sometimes', 'nullable', 'in:today,week'],
            'category' => ['sometimes', 'nullable', Rule::in(HealthcareDiscoveryService::CATEGORIES)],
            'profession' => ['sometimes', 'nullable', Rule::in(Professional::PROFESSIONS)],
            'specialty' => ['sometimes', 'nullable', 'string', 'max:150'],
            'organizationType' => ['sometimes', 'nullable', Rule::in(HealthcareOrganization::types())],
            'district' => ['sometimes', 'nullable', 'string', 'max:100'],
            'visitMode' => ['sometimes', 'nullable', 'in:in_person,video,home'],
            'gender' => ['sometimes', 'nullable', 'in:female,male'],
            // Whole taka, the way a visitor thinks of a fee.
            'feeMax' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:1000000'],
            'emergency' => ['sometimes', 'boolean'],
            'openNow' => ['sometimes', 'boolean'],
            'kind' => ['sometimes', 'nullable', 'in:blood,urine,stool,saliva,imaging'],
            'homeCollection' => ['sometimes', 'boolean'],
            'delivery' => ['sometimes', 'nullable', 'in:in_person,video,home'],
            // Packages suitable for this age.
            'age' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:120'],
            // The visitor's own point, sent only after they ask for places near them. Never stored.
            'lat' => ['nullable', 'required_with:lng', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'required_with:lat', 'numeric', 'between:-180,180'],
        ];
    }

    public function text(string $field): ?string
    {
        $value = $this->validated($field);

        return is_string($value) ? $value : null;
    }

    /** The highest fee a visitor accepts, in minor units, or null. */
    public function feeMaxMinor(): ?int
    {
        $value = $this->validated('feeMax');

        return $value === null ? null : (int) $value * 100;
    }

    /** True when a yes/no filter was sent as yes. */
    public function flag(string $field): bool
    {
        return (bool) $this->validated($field, false);
    }

    /**
     * The visitor's point, when both halves were sent.
     *
     * @return array{float, float}|null
     */
    public function point(): ?array
    {
        [$lat, $lng] = [$this->validated('lat'), $this->validated('lng')];

        return $lat === null || $lng === null ? null : [(float) $lat, (float) $lng];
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
