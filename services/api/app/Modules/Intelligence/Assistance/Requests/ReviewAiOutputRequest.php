<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The body of a review decision about one AI output. */
final class ReviewAiOutputRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            'decision' => ['required', 'in:approved,rejected'],
            'corrected_text' => ['prohibited_unless:decision,approved', 'sometimes', 'required', 'string', 'max:12000'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
