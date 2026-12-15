<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Requests;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordAmendment;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

/**
 * The fields every clinical entry shares. A new entry names the patient, workspace and time, or an
 * empty record made earlier. A correction sends only what changes, with a reason and the version.
 */
abstract class ClinicalEntryRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    abstract protected function contentRules(): array;

    /**
     * Request field => column, for every content field.
     *
     * @return array<string, string>
     */
    abstract protected function columns(): array;

    /**
     * Content fields that are kept in another table. saveLinks() stores them.
     *
     * @return list<string>
     */
    protected function linkFields(): array
    {
        return [];
    }

    /** Runs right after the entry is saved, in the same transaction. */
    public function saveLinks(ClinicalEntry $entry): void {}

    /** Consent and ownership are checked by ClinicalEntryService. */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function amending(): bool
    {
        return $this->route('id') !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $moment = [...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'];
        $envelope = $this->amending() ? [
            'version' => ['required', 'integer', 'min:1'],
            'reasonCode' => ['required', Rule::in(ClinicalRecordAmendment::REASONS)],
            'enteredInError' => ['sometimes', 'accepted'],
            'eventAt' => ['sometimes', ...$moment],
        ] : [
            'recordId' => ['sometimes', 'uuid'],
            'patientId' => ['required_without:recordId', 'prohibits:recordId', 'uuid'],
            'workspaceId' => ['required_without:recordId', 'prohibits:recordId', 'uuid'],
            'eventAt' => ['required_without:recordId', 'prohibits:recordId', ...$moment],
        ];

        return [...$envelope, ...$this->contentRules()];
    }

    /**
     * @return list<callable>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if (! $this->amending()) {
                return;
            }
            $changes = $this->hasAny(['eventAt', ...array_keys($this->columns()), ...$this->linkFields()]);
            if ($this->boolean('enteredInError') === $changes) {
                $validator->errors()->add('enteredInError', 'Send either the corrected fields or enteredInError, not both.');
            }
        }];
    }

    /**
     * Only the sent fields, named as the table names them.
     *
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        $attributes = [];
        foreach ($this->columns() as $field => $column) {
            if ($this->has($field)) {
                $attributes[$column] = $this->validated($field);
            }
        }

        return $attributes;
    }

    /** Checks that need to know the record: linked data must belong to the same patient and workspace. */
    public function checkAgainst(PatientRecord $record, ?ClinicalEntry $current): void
    {
        $encounterId = $this->attributesToSave()['encounter_id'] ?? null;
        if ($encounterId !== null && ! Encounter::query()->whereKey($encounterId)->whereHas('record', fn ($q) => $q
            ->where('patient_id', $record->patient_id)->where('workspace_id', $record->workspace_id)
            ->where('status', '!=', ClinicalRecordStatus::EnteredInError))->exists()) {
            throw ValidationException::withMessages(['encounterId' => ['This encounter does not belong to the same patient and workspace.']]);
        }
    }

    public function actor(): User
    {
        /** @var User */
        return $this->user();
    }

    /** `required` for a new entry, optional in a correction. */
    protected function need(): string
    {
        return $this->amending() ? 'sometimes' : 'bail';
    }

    /**
     * A code means nothing without its system, so both are sent together or not at all.
     *
     * @param  list<string>  $systems
     * @return array<string, list<mixed>>
     */
    protected function codeRules(string $systemField, array $systems): array
    {
        return [
            $systemField => ['nullable', 'present_with:code', 'required_with:code', Rule::in($systems)],
            'code' => ['nullable', "present_with:{$systemField}", "required_with:{$systemField}", 'string', 'max:64', 'regex:/^[A-Za-z0-9.\-]+$/D'],
        ];
    }
}
