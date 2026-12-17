<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Requests;

use App\Modules\Platform\AccessManagement\Enums\AccessReviewDecision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The member and the date are fixed; a correction changes only what was decided and why. */
final class UpdateAccessReviewRequest extends FormRequest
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
            'decision' => ['sometimes', 'required', Rule::enum(AccessReviewDecision::class)],
            'comment' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
