<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a service price. */
final class StoreServicePriceRequest extends FormRequest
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
            'serviceOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('service_offerings', 'id')],
            'testOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('test_offerings', 'id')],
            'packageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_packages', 'id')],
            'amountMinor' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'effectiveFrom' => ['required', ...Timestamp::RULES],
            'effectiveUntil' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'productId' => ['sometimes', 'nullable', 'uuid', Rule::exists('products', 'id')],
        ];
    }
}
