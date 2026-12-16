<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Requests;

use App\Modules\HealthcareNetwork\Professions\Policies\ProfessionPolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;

class StoreProfessionRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(ProfessionPolicy::class)->manage($this->user());
    }

    protected function table(): string
    {
        return 'professions';
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [...parent::rules(), 'regulatorCode' => ['sometimes', 'nullable', 'string', 'max:32', 'regex:/^[A-Z0-9-]+$/']];
    }

    /**
     * The validated fields under their column names.
     *
     * @return array<string, mixed>
     */
    public function columns(): array
    {
        $columns = $this->safe()->except(['version', 'regulatorCode']);

        return $this->has('regulatorCode') ? [...$columns, 'regulator_code' => $this->validated('regulatorCode')] : $columns;
    }
}
