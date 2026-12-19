<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A person's decision on an open match. */
final class ReviewPatientMatchRequest extends FormRequest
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
            'decision' => ['required', Rule::in(['same_person', 'different', 'cannot_decide'])],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
