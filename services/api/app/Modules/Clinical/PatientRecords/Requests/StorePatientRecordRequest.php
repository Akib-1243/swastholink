<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The author, source and recording time come from the server, never from the client. */
final class StorePatientRecordRequest extends FormRequest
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
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'recordKind' => ['required', Rule::enum(ClinicalRecordKind::class)],
            'eventAt' => ['required', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
        ];
    }
}
