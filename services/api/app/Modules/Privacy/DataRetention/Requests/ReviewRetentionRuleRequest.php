<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Requests;

use App\Modules\Privacy\DataRetention\Policies\RetentionRulePolicy;
use Illuminate\Foundation\Http\FormRequest;

final class ReviewRetentionRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(RetentionRulePolicy::class)->manage($this->user());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:activate,retire'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
