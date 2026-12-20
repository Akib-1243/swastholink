<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Requests;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\HealthcareNetwork\Specialties\Policies\SpecialtyPolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;
use Illuminate\Validation\Rule;

final class SaveSpecialtyRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(SpecialtyPolicy::class)->manage($this->user());
    }

    protected function table(): string
    {
        return 'specialties';
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'iconKey' => ['sometimes', 'nullable', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'commonProblems' => ['sometimes', 'nullable', 'array', 'list', 'max:20'],
            'commonProblems.*' => ['string', 'max:80', 'not_regex:/[\r\n]/'],
            'position' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:999'],
            'parentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('specialties', 'id'), Rule::notIn([$this->route('id')])],
        ];
    }

    /**
     * The validated fields as table columns, without `version`.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $fields = $this->safe()->except('version');
        $names = ['iconKey' => 'icon_key', 'position' => 'position', 'parentId' => 'parent_id', 'description' => 'description'];
        $columns = [];
        foreach ($fields as $field => $value) {
            if ($field === 'commonProblems') {
                $columns['search_terms'] = Specialty::joinProblems($value);
            } else {
                $columns[$names[$field] ?? $field] = $value;
            }
        }

        return $columns;
    }
}
