<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A unit of blood is matched to a request. */
final class MatchBloodRequest extends FormRequest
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
            'unitId' => ['required', 'uuid'],
            'result' => ['sometimes', 'string', 'max:32'],
        ];
    }
}
