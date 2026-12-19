<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Requests;

use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/** The body that creates a financial report run. */
final class StoreFinancialReportRunRequest extends FormRequest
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
            'reportType' => ['required', 'string', 'max:64'],
            'periodStart' => ['required', 'date_format:Y-m-d'],
            'periodEnd' => ['required', 'date_format:Y-m-d'],
            'documentId' => ['sometimes', 'nullable', 'uuid', Rule::exists('documents', 'id')],
            'finishedAt' => ['sometimes', 'nullable', ...Timestamp::RULES],
            'errorCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
