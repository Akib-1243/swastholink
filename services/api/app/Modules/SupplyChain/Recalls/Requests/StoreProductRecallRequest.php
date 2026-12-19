<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a product recall. */
final class StoreProductRecallRequest extends FormRequest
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
            'batchId' => ['required', 'uuid', Rule::exists('product_batches', 'id')],
            'reference' => ['sometimes', 'nullable', 'string', 'max:64'],
            'reason' => ['required', 'string', 'max:20000'],
            'severity' => ['required', 'string', 'max:16', Rule::in(['low', 'medium', 'high'])],
            'initiatedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
        ];
    }
}
