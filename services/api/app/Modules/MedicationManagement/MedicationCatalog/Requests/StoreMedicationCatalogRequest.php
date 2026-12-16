<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Requests;

use App\Modules\MedicationManagement\MedicationCatalog\Enums\MedicationStatus;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Policies\MedicationCatalogPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicationCatalogRequest extends FormRequest
{
    private const array COLUMNS = ['codeSystem' => 'code_system', 'code' => 'code', 'genericName' => 'generic_name', 'brandName' => 'brand_name',
        'strength' => 'strength', 'form' => 'form', 'routeCode' => 'route_code', 'manufacturer' => 'manufacturer', 'prescriptionRequired' => 'prescription_required',
        'isAntibiotic' => 'is_antibiotic', 'isControlled' => 'is_controlled', 'release' => 'release', 'status' => 'status'];

    public function authorize(): bool
    {
        return $this->user() !== null && app(MedicationCatalogPolicy::class)->manage($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'codeSystem' => ['bail', 'required', Rule::in(MedicationCatalog::CODE_SYSTEMS)],
            'code' => ['bail', 'required', 'string', 'max:64', 'regex:/^[A-Za-z0-9.\-]+$/D',
                Rule::unique('medication_catalog', 'code')->where('code_system', $this->string('codeSystem')->toString())],
            ...$this->details('bail'),
        ];
    }

    /**
     * Only the sent fields, named as the table names them.
     *
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $attributes = [];
        foreach (self::COLUMNS as $field => $column) {
            if ($this->has($field)) {
                $attributes[$column] = $this->validated($field);
            }
        }

        return $attributes;
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function details(string $need): array
    {
        return [
            'genericName' => [$need, 'required', 'string', 'max:255'],
            'brandName' => ['sometimes', 'nullable', 'string', 'max:255'],
            'strength' => ['sometimes', 'nullable', 'string', 'max:120'],
            'form' => ['sometimes', 'nullable', 'string', 'max:120'],
            'routeCode' => ['sometimes', 'nullable', 'string', 'max:32'],
            'manufacturer' => ['sometimes', 'nullable', 'string', 'max:200'],
            'prescriptionRequired' => ['sometimes', 'boolean'],
            'isAntibiotic' => ['sometimes', 'boolean'],
            'isControlled' => ['sometimes', 'boolean'],
            // Which import of the national list this came from.
            'release' => [$need, 'required', 'string', 'max:32'],
            'status' => ['sometimes', Rule::enum(MedicationStatus::class)],
        ];
    }
}
