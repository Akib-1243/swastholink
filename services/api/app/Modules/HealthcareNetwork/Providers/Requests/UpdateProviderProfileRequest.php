<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Requests;

use App\Modules\HealthcareNetwork\Providers\Enums\PublicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateProviderProfileRequest extends FormRequest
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
            'publicName' => ['sometimes', 'required', 'string', 'max:150'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'publicationStatus' => ['sometimes', Rule::enum(PublicationStatus::class)],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * The sent text under its column names.
     *
     * @return array<string, mixed>
     */
    public function text(): array
    {
        $text = $this->safe()->only('summary');

        return $this->has('publicName') ? [...$text, 'public_name' => trim((string) $this->validated('publicName'))] : $text;
    }
}
