<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Requests;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Policies\ProviderProfilePolicy;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\HealthcareOrganizationQuery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Adds a healthcare profile to an existing organization with POST; changes it with PATCH. */
final class SaveProviderProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $policy = app(ProviderProfilePolicy::class);
        if ($this->isMethod('PATCH')) {
            return $policy->update($this->user(), app(HealthcareOrganizationQuery::class)->visibleTo($this->user())->findOrFail($this->route('id')));
        }
        $id = $this->input('organizationId');

        // A malformed id is a validation error, not a refusal.
        return ! Str::isUuid($id) || $policy->create($this->user(), $id);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'organizationId' => $creating ? ['required', 'uuid'] : ['prohibited'],
            'organizationType' => [$creating ? 'required' : 'sometimes', 'string', Rule::in(HealthcareOrganization::types())],
            // What visitors read about the organization; not part of the review.
            'summary' => ['sometimes', 'nullable', 'string', 'max:500'],
            'ambulanceAvailable' => ['sometimes', 'boolean'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
