<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a promotion. */
final class StorePromotionRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:32'],
            'title' => ['required', 'string', 'max:150'],
            'discountKind' => ['required', 'string', 'max:16', Rule::in(['percent', 'amount'])],
            'percentOff' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'amountMinor' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/D'],
            'startsAt' => ['required', ...Timestamp::RULES],
            'endsAt' => ['required', ...Timestamp::RULES],
            'usageLimit' => ['sometimes', 'nullable', 'integer'],
        ];
    }
}
