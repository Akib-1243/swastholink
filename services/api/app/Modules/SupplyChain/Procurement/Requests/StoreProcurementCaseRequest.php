<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a procurement case. */
final class StoreProcurementCaseRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:200'],
        ];
    }
}
