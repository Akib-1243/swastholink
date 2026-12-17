<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Requests;

use App\Modules\Platform\AccessManagement\Actions\CreateAccessReview;
use App\Modules\Platform\AccessManagement\Enums\AccessReviewDecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreAccessReviewRequest extends FormRequest
{
    /** Who may review depends on the member, so CreateAccessReview decides it. */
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
            'membershipId' => ['required', 'uuid'],
            'decision' => ['required', Rule::enum(AccessReviewDecision::class)],
            'comment' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
