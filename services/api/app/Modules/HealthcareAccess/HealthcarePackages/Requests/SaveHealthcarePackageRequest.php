<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Requests;

use App\Modules\HealthcareAccess\HealthcarePackages\Policies\HealthcarePackagePolicy;
use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Creates with POST; with PATCH only the sent fields change, and `items` replaces the whole list. */
final class SaveHealthcarePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $workspace = $this->isMethod('PATCH')
            ? app(HealthcarePackageQuery::class)->visibleTo($this->user())->findOrFail($this->route('id'))->workspace_id
            : $this->input('workspaceId');

        // A malformed id is a validation error, not a refusal.
        return ! Str::isUuid($workspace) || app(HealthcarePackagePolicy::class)->manage($this->user(), $workspace);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $need = $creating ? 'bail' : 'sometimes';

        return [
            'workspaceId' => $creating ? ['required', 'uuid'] : ['prohibited'],
            'name' => [$need, 'required', 'string', 'max:150'],
            'price' => ['sometimes', 'nullable', 'array:amount,currency'],
            'price.amount' => ['required_with:price', 'string', 'regex:/^(0|[1-9]\d{0,8})(\.\d{1,2})?$/D'],
            'price.currency' => ['required_with:price', 'in:BDT'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:300'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            // The usual price, shown struck through beside a lower `price`.
            'compareAt' => ['sometimes', 'nullable', 'array:amount,currency'],
            'compareAt.amount' => ['required_with:compareAt', 'string', 'regex:/^(0|[1-9]\d{0,8})(\.\d{1,2})?$/D'],
            'compareAt.currency' => ['required_with:compareAt', 'in:BDT'],
            'genderRule' => ['sometimes', 'in:any,female,male'],
            'ageMinYears' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:120'],
            'ageMaxYears' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:120', 'gte:ageMinYears'],
            'validityDays' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:730'],
            'homeCollection' => ['sometimes', 'boolean'],
            'items' => [$need, 'required', 'array', 'list', 'min:1', 'max:30'],
            'items.*' => ['array:serviceId,testId,quantity'],
            'items.*.serviceId' => ['bail', 'required_without:items.*.testId', 'prohibits:items.*.testId', 'uuid', 'distinct:ignore_case',
                Rule::exists('service_catalog', 'id')->where('status', 'active')],
            'items.*.testId' => ['bail', 'uuid', 'distinct:ignore_case', Rule::exists('test_catalog', 'id')->where('status', 'active')],
            'items.*.quantity' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'publicationStatus' => $creating ? ['prohibited'] : ['sometimes', 'in:draft,published'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
