<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Requests;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\Diagnostics\DiagnosticResults\Enums\DiagnosticResultStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use App\Shared\Http\Timestamp;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** For a new result and for a correction. The observations are recorded first. */
final class StoreDiagnosticResultRequest extends ClinicalEntryRequest
{
    protected function contentRules(): array
    {
        return [
            'orderId' => $this->amending() ? ['missing'] : ['sometimes', 'uuid', 'required_with:orderVersion', 'prohibits:recordId'],
            'orderVersion' => $this->amending() ? ['missing'] : ['required_with:orderId', 'integer', 'min:1'],
            'title' => [$this->need(), 'required', 'string', 'max:255'],
            'conclusion' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'reportStatus' => [$this->need(), 'required', Rule::enum(DiagnosticResultStatus::class)],
            'issuedAt' => ['sometimes', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
            'observationIds' => [$this->need(), 'required', 'array', 'list', 'max:50'],
            'observationIds.*' => ['uuid', 'distinct:ignore_case'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'title', 'conclusion' => 'conclusion', 'reportStatus' => 'report_status', 'issuedAt' => 'issued_at'];
    }

    protected function linkFields(): array
    {
        return ['observationIds'];
    }

    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();

        return $this->has('issuedAt') ? [...$attributes, 'issued_at' => Timestamp::from($this, 'issuedAt')] : $attributes;
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        $ids = $this->observationIds();
        if ($ids !== null && Observation::query()->whereKey($ids)->whereHas('record', fn ($q) => $q->current()
            ->where('patient_id', $record->patient_id)->where('workspace_id', $record->workspace_id))->count() !== count($ids)) {
            throw ValidationException::withMessages(['observationIds' => ['Every observation must belong to the same patient and workspace.']]);
        }
    }

    public function saveLinks(ClinicalEntry $entry): void
    {
        $ids = $this->observationIds();
        if ($ids !== null && $entry instanceof DiagnosticReport) {
            $entry->setObservations($ids);
        }
    }

    /**
     * @return list<string>|null
     */
    private function observationIds(): ?array
    {
        /** @var list<string>|null $ids */
        $ids = $this->validated('observationIds');

        return $ids === null ? null : array_map(Str::lower(...), $ids);
    }
}
