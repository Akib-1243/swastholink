<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Requests;

use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Organizations\Policies\DepartmentPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Creates with POST; with PATCH only the sent fields change. */
final class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $id = (string) $this->route('id');
        abort_unless(Str::isUuid($id), 404);

        // Checked before validation, so the uniqueness rule cannot reveal codes to outsiders.
        return app(DepartmentPolicy::class)->manage($this->user(), Organization::query()->findOrFail($id));
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => Str::upper(trim($this->input('code')))]);
        }
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $need = $this->isMethod('PATCH') ? 'sometimes' : 'bail';

        return [
            'name' => [$need, 'required', 'string', 'max:150'],
            'code' => [$need, 'required', 'string', 'max:32', 'regex:/^[A-Z0-9]+(?:[-_][A-Z0-9]+)*$/',
                Rule::unique('departments', 'code')->where('organization_id', $this->route('id'))->ignore($this->route('departmentId'))],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }
}
