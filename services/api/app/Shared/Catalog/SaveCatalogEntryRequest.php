<?php

declare(strict_types=1);

namespace App\Shared\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The fields every shared list has. Creates with POST; with PATCH only the sent fields change. */
abstract class SaveCatalogEntryRequest extends FormRequest
{
    abstract protected function table(): string;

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
            'code' => [$need, 'required', 'string', 'max:32', 'regex:/^[A-Z0-9]+(?:[-_][A-Z0-9]+)*$/', Rule::unique($this->table(), 'code')->ignore($id)],
            'name' => [$need, 'required', 'string', 'max:150'],
            'slug' => [$need, 'required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique($this->table(), 'slug')->ignore($id)],
            'status' => ['sometimes', 'in:active,inactive'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }
}
