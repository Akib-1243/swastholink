<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** The amendment of a nursing note. */
final class AmendNursingNoteRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:20000'],
            'reason' => ['required', 'string', 'max:2000'],
        ];
    }
}
