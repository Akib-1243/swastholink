<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Requests;

use App\Modules\Diagnostics\TestCatalog\Policies\TestOfferingPolicy;
use App\Modules\Diagnostics\TestCatalog\Queries\TestOfferingQuery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Creates with POST; with PATCH only the sent fields change. The test itself never changes. */
final class SaveTestOfferingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $workspace = $this->isMethod('PATCH')
            ? app(TestOfferingQuery::class)->visibleTo($this->user())->findOrFail($this->route('id'))->workspace_id
            : $this->input('workspaceId');

        // A malformed id is a validation error, not a refusal.
        return ! Str::isUuid($workspace) || app(TestOfferingPolicy::class)->manage($this->user(), $workspace);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'workspaceId' => $creating ? ['required', 'uuid'] : ['prohibited'],
            'testId' => $creating ? ['bail', 'required', 'uuid', Rule::exists('test_catalog', 'id')->where('status', 'active')] : ['prohibited'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'turnaroundHours' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:2160'],
            'preparation' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'homeCollection' => ['sometimes', 'boolean'],
            'price' => ['sometimes', 'nullable', 'array:amount,currency'],
            'price.amount' => ['required_with:price', 'string', 'regex:/^(0|[1-9]\d{0,8})(\.\d{1,2})?$/D'],
            'price.currency' => ['required_with:price', 'in:BDT'],
            'publicationStatus' => $creating ? ['prohibited'] : ['sometimes', 'in:draft,published,suspended'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
