<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Requests;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Requests\ClinicalEntryRequest;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** For a new entry and for a correction. */
final class StoreEncounterRequest extends ClinicalEntryRequest
{
    public function attributesToSave(): array
    {
        $attributes = parent::attributesToSave();

        return $this->has('endedAt') ? [...$attributes, 'ended_at' => Timestamp::from($this, 'endedAt')] : $attributes;
    }

    public function rules(): array
    {
        $rules = parent::rules();
        if ($this->amending()) {
            $rules['appointmentId'] = ['prohibited'];
        } elseif ($this->filled('appointmentId')) {
            $rules['appointmentId'] = ['required', 'uuid', 'prohibits:recordId'];
            $rules['patientId'] = ['prohibited'];
            $rules['workspaceId'] = ['prohibited'];
        }

        return $rules;
    }

    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        $facilityId = $this->attributesToSave()['facility_id'] ?? null;
        if ($facilityId !== null && ! HealthcareFacility::query()->whereKey($facilityId)->where('status', 'active')
            ->whereHas('healthcareOrganization', fn ($q) => $q->whereIn('organization_id', Workspace::query()->whereKey($record->workspace_id)->select('organization_id')))->exists()) {
            throw ValidationException::withMessages(['facilityId' => ['This facility does not belong to the same organization.']]);
        }

        $wasEnded = $current instanceof Encounter ? $current->ended_at : null;
        $endedAt = Timestamp::from($this, 'endedAt') ?? $wasEnded;
        if ($endedAt !== null && ($wasEnded === null || $endedAt->lt(Timestamp::from($this, 'eventAt') ?? $record->event_at))) {
            throw ValidationException::withMessages(['endedAt' => [$wasEnded === null ? 'Complete this encounter first.' : 'An encounter cannot end before it starts.']]);
        }
    }

    protected function contentRules(): array
    {
        return [
            'encounterType' => [$this->need(), 'required', Rule::in(Encounter::TYPES)],
            'appointmentId' => ['sometimes', 'uuid', 'prohibits:recordId'],
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            // A new encounter ends with the complete action.
            'endedAt' => $this->amending() ? ['sometimes', ...Timestamp::RULES, 'before_or_equal:+5 minutes'] : ['prohibited'],
        ];
    }

    protected function columns(): array
    {
        return ['appointmentId' => 'appointment_id', 'encounterType' => 'encounter_type', 'facilityId' => 'facility_id', 'endedAt' => 'ended_at'];
    }
}
