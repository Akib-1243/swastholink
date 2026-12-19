<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a listing. */
final class StoreListingRequest extends FormRequest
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
            'workspaceId' => ['required', 'uuid', Rule::exists('workspaces', 'id')],
            'serviceOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('service_offerings', 'id')],
            'testOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('test_offerings', 'id')],
            'packageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_packages', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:190'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:20000'],
        ];
    }
}
