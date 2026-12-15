<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthTimeline\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Filters of the timeline and the graph. */
final class HealthTimelineRequest extends FormRequest
{
    /** PatientQuery decides who may look. */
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
            'recordKind' => ['sometimes', 'nullable', Rule::enum(ClinicalRecordKind::class)],
            'from' => ['sometimes', ...Timestamp::RULES],
            'to' => ['sometimes', ...Timestamp::RULES, 'after_or_equal:from'],
        ];
    }
}
