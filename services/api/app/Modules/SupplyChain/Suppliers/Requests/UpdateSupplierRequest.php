<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a supplier that may be changed. Its workspace never changes. */
final class UpdateSupplierRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'organizationId' => ['sometimes', 'nullable', 'uuid', Rule::exists('organizations', 'id')],
            'name' => ['sometimes', 'string', 'max:200'],
            'supplierCode' => ['sometimes', 'string', 'max:64'],
            'phoneE164' => ['sometimes', 'nullable', 'string', 'max:16'],
            'email' => ['sometimes', 'nullable', 'string', 'max:254', 'email'],
            'licenseNumber' => ['sometimes', 'nullable', 'string', 'max:64'],
            'licenseExpiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ];
    }
}
