<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The answer to a data-subject request.
 *
 * A refusal must say why, so the reason is required there and nowhere else.
 */
final class ResolveDataSubjectRequestRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'reasonCode' => ['sometimes', 'nullable', 'string', 'max:64'],
            'version' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }

    /** The reason, when one was given. */
    public function reasonCode(): ?string
    {
        $reason = $this->validated('reasonCode');

        return is_string($reason) && $reason !== '' ? $reason : null;
    }
}
