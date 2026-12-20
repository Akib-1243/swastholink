<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Requests;

use App\Modules\Diagnostics\TestCatalog\Policies\DiagnosticTestPolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;

final class SaveDiagnosticTestRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(DiagnosticTestPolicy::class)->manage($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'specimenType' => ['sometimes', 'nullable', 'string', 'max:100'],
            'loincCode' => ['sometimes', 'nullable', 'string', 'max:16', 'regex:/\A[0-9]{1,7}-[0-9]\z/'],
            'isImaging' => ['sometimes', 'boolean'],
            'preparation' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * The sent fields, named as the table names them.
     *
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $columns = ['specimenType' => 'specimen_type', 'loincCode' => 'loinc_code', 'isImaging' => 'is_imaging', 'preparation' => 'preparation_text'];
        $data = $this->safe()->except(['version', ...array_keys($columns)]);
        foreach ($columns as $field => $column) {
            if ($this->has($field)) {
                $data[$column] = $this->validated($field);
            }
        }

        return $data;
    }

    protected function table(): string
    {
        return 'test_catalog';
    }
}
