<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Requests;

use App\Modules\HealthcareNetwork\Providers\Policies\ProviderProfilePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

final class StoreProviderProfileRequest extends FormRequest
{
    /** A malformed id is left to the rules, which answer 422. */
    public function authorize(): bool
    {
        $id = $this->input('workspaceId');

        return ! Str::isUuid($id) || app(ProviderProfilePolicy::class)->manage($this->user(), $id);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid'],
            'publicName' => ['required', 'string', 'max:150'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
