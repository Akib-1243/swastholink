<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of one feedback entry about an AI output. */
final class StoreAiFeedbackRequest extends FormRequest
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
            'output_id' => ['required', 'uuid', Rule::exists('ai_outputs', 'id')],
            'helpful' => ['required', 'boolean'],
            'reason_code' => ['nullable', 'string', 'max:64'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
