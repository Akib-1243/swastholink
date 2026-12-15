<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RequestBreakGlassAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid'],
            'reasonCode' => ['required', 'in:life_threatening,patient_unresponsive,consent_unavailable'],
            'justification' => ['required', 'string', 'max:1000'],
            'durationMinutes' => ['required', 'integer', 'min:5', 'max:240'],
        ];
    }
}
