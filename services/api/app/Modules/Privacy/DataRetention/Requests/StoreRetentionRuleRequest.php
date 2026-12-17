<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * A new retention rule.
 *
 * A rule says how long one kind of record is kept and what happens then. It is
 * created as a draft, so it cannot change what is kept until it is reviewed.
 */
final class StoreRetentionRuleRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'recordKind' => ['required', 'string', 'max:64'],
            'jurisdiction' => ['required', 'string', 'size:2'],
            'policyVersion' => ['required', 'string', 'max:32'],
            'retentionDays' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'action' => ['required', 'in:delete,anonymise,keep'],
            'legalBasis' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * The stored columns. Only the allowlist above is read.
     *
     * @return array<string, mixed>
     */
    public function ruleAttributes(): array
    {
        return [
            'record_kind' => $this->validated('recordKind'),
            'jurisdiction' => $this->validated('jurisdiction'),
            'policy_version' => $this->validated('policyVersion'),
            'retention_days' => $this->validated('retentionDays'),
            'action' => $this->validated('action'),
            'legal_basis' => $this->validated('legalBasis'),
        ];
    }
}
