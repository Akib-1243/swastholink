<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * One value of a short shared list.
 *
 * The namespace, the code, the display name and the release identify the entry,
 * so those are the only fields a write may change.
 */
final class SaveMasterDataEntryRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');
        $need = $creating ? 'bail' : 'sometimes';
        $id = $this->route('id');

        return [
            'namespace' => [$need, 'required', 'string', 'max:64'],
            'code' => [$need, 'required', 'string', 'max:64'],
            'display' => [$need, 'required', 'string', 'max:255'],
            'displayBn' => ['sometimes', 'nullable', 'string', 'max:255'],
            'release' => [$need, 'required', 'string', 'max:32'],
            'status' => ['sometimes', 'in:active,retired'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * The stored columns. Only the allowlist above is read.
     *
     * On a change only the fields that were sent are returned, so a partial
     * update never clears a field the caller did not mention.
     *
     * @return array<string, mixed>
     */
    public function entryAttributes(): array
    {
        $attributes = [];

        foreach (['namespace', 'display', 'release'] as $field) {
            if ($this->has($field)) {
                $attributes[$field] = $this->validated($field);
            }
        }

        if ($this->has('code')) {
            $attributes['code'] = Str::upper((string) $this->validated('code'));
        }

        if ($this->has('displayBn')) {
            $attributes['display_bn'] = $this->validated('displayBn');
        }

        return $attributes;
    }
}
