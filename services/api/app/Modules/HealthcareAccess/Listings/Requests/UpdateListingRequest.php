<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The fields of a listing that may be changed. Its workspace never changes. */
final class UpdateListingRequest extends FormRequest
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
            'serviceOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('service_offerings', 'id')],
            'testOfferingId' => ['sometimes', 'nullable', 'uuid', Rule::exists('test_offerings', 'id')],
            'packageId' => ['sometimes', 'nullable', 'uuid', Rule::exists('healthcare_packages', 'id')],
            'title' => ['sometimes', 'string', 'max:200'],
            'slug' => ['sometimes', 'string', 'max:190'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:20000'],
        ];
    }
}
