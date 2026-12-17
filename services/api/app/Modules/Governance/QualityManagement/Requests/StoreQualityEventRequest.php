<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A new quality event. */
final class StoreQualityEventRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid'],
            'category' => ['required', 'string', 'max:64'],
            'title' => ['required', 'string', 'max:200'],
            'details' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'occurredAt' => ['required', 'string', 'date'],
        ];
    }
}
