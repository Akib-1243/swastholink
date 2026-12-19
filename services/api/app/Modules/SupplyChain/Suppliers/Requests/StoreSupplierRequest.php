<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a supplier. */
final class StoreSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'organizationId' => ['sometimes', 'nullable', 'uuid', Rule::exists('organizations', 'id')],
            'name' => ['required', 'string', 'max:200'],
            'supplierCode' => ['required', 'string', 'max:64'],
            'phoneE164' => ['sometimes', 'nullable', 'string', 'max:16'],
            'email' => ['sometimes', 'nullable', 'string', 'max:254', 'email'],
            'licenseNumber' => ['sometimes', 'nullable', 'string', 'max:64'],
            'licenseExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
