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
        return [...parent::rules(), 'specimenType' => ['sometimes', 'nullable', 'string', 'max:100']];
    }

    /**
     * The sent fields, named as the table names them.
     *
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $data = $this->safe()->except(['version', 'specimenType']);

        return $this->has('specimenType') ? [...$data, 'specimen_type' => $this->validated('specimenType')] : $data;
    }

    protected function table(): string
    {
        return 'test_catalog';
    }
}
