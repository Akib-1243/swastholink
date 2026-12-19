<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a service price that may be changed. Its workspace never changes. */
final class UpdateServicePriceRequest extends FormRequest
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
            'testOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('test_offerings', 'id')],
            'packageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_packages', 'id')],
            'amountMinor' => ['sometimes', 'integer', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'effectiveFrom' => ['sometimes', ...Timestamp::RULES],
            'effectiveUntil' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'productId' => ['sometimes', 'nullable', 'uuid', Rule::exists('products', 'id')],
        ];
    }
}
