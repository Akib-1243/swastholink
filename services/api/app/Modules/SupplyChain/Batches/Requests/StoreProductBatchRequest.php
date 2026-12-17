<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreProductBatchRequest extends FormRequest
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
        $today = now('Asia/Dhaka')->toDateString();

        return [
            'productId' => ['required', 'uuid'],
            'lotNumber' => ['required', 'string', 'max:64'],
            'manufacturer' => ['sometimes', 'nullable', 'string', 'max:200'],
            'manufacturedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', "before_or_equal:{$today}"],
            'expiresOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', "after_or_equal:{$today}", 'after:manufacturedOn'],
        ];
    }
}
