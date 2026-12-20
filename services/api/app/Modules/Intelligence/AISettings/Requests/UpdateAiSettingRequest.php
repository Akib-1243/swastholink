<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The body of an enable or disable step for one synthetic task setting. */
final class UpdateAiSettingRequest extends FormRequest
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
            'enabled' => ['required', 'boolean'],
            'approved_review_id' => ['nullable', 'uuid'],
        ];
    }
}
