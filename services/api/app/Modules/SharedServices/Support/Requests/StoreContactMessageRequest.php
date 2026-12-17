<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Requests;

use App\Modules\SharedServices\Support\Enums\ContactTopic;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Anyone may send it, without an account. */
final class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'topic' => ['required', Rule::enum(ContactTopic::class)],
            'body' => ['required', 'string', 'max:4000'],
        ];
    }
}
