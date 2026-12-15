<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Requests;

use App\Modules\HealthcareNetwork\Specialties\Policies\SpecialtyPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Creates with POST; with PATCH only the sent fields change. */
final class SaveSpecialtyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(SpecialtyPolicy::class)->manage($this->user());
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => Str::upper($this->input('code'))]);
        }
        if ($this->isMethod('POST') && ! $this->filled('slug') && is_string($this->input('name'))) {
            $this->merge(['slug' => Str::slug($this->input('name'))]);
        }
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $need = $creating ? 'bail' : 'sometimes';
        $id = $this->route('id');

        return [
            'code' => [$need, 'required', 'string', 'max:32', 'regex:/^[A-Z0-9]+(?:[-_][A-Z0-9]+)*$/', Rule::unique('specialties', 'code')->ignore($id)],
            'name' => [$need, 'required', 'string', 'max:150'],
            'slug' => [$need, 'required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('specialties', 'slug')->ignore($id)],
            'status' => ['sometimes', 'in:active,inactive'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
