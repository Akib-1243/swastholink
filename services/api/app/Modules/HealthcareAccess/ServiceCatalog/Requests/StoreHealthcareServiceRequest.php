<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\ServiceCatalog\Requests;

use App\Modules\HealthcareAccess\ServiceCatalog\Policies\HealthcareServicePolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;

final class StoreHealthcareServiceRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(HealthcareServicePolicy::class)->manage($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'iconKey' => ['sometimes', 'nullable', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
        ];
    }

    /**
     * The sent fields, named as the table names them.
     *
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $data = $this->safe()->except(['version', 'description', 'iconKey']);
        foreach (['description' => 'description', 'iconKey' => 'icon_key'] as $field => $column) {
            if ($this->has($field)) {
                $data[$column] = $this->validated($field);
            }
        }

        return $data;
    }

    protected function table(): string
    {
        return 'service_catalog';
    }
}
