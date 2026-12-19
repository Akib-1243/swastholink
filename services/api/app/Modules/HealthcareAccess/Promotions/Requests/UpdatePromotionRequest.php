<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a promotion that may be changed. Its workspace never changes. */
final class UpdatePromotionRequest extends FormRequest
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
            'code' => ['sometimes', 'string', 'max:32'],
            'title' => ['sometimes', 'string', 'max:150'],
            'discountKind' => ['sometimes', 'string', 'max:16', Rule::in(['percent', 'amount'])],
            'percentOff' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'amountMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'startsAt' => ['sometimes', ...Timestamp::RULES],
            'endsAt' => ['sometimes', ...Timestamp::RULES],
            'usageLimit' => ['sometimes', 'nullable', 'integer'],
        ];
    }
}
