<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;

final class CompleteEncounterRequest extends FormRequest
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
            'version' => ['required', 'integer', 'min:1'],
            // Ends now when left out.
            'endedAt' => ['sometimes', ...Timestamp::RULES, 'before_or_equal:+5 minutes'],
        ];
    }
}
