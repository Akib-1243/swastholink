<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The decision on a dispute that is settled in favour of the claim.
 *
 * A rejected dispute has no resolution, so it uses the shared status request.
 */
final class ResolveDisputeRequest extends FormRequest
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
            'resolution' => ['required', 'string', 'max:10000'],
        ];
    }
}
