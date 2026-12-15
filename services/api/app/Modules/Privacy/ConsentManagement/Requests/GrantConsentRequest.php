<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Requests;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentAction;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentPurpose;
use App\Modules\Privacy\ConsentManagement\Policies\ConsentPolicy;
use App\Shared\Http\Timestamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * From the patient this gives consent; from a provider it only asks for it.
 *
 * @phpstan-type ConsentInput array{purpose: string, valid_from: \Illuminate\Support\Carbon, valid_until: \Illuminate\Support\Carbon}
 */
final class GrantConsentRequest extends FormRequest
{
    private ?bool $fromPatient = null;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function fromPatient(): bool
    {
        $id = $this->input('patientId');

        return $this->fromPatient ??= Str::isUuid($id)
            && app(ConsentPolicy::class)->decide($this->user(), Patient::query()->find($id));
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $patient = $this->fromPatient();

        return [
            'patientId' => ['required', 'uuid'],
            'recipientProfessionalId' => ['required_without:recipientWorkspaceId', 'prohibits:recipientWorkspaceId', 'uuid'],
            'recipientWorkspaceId' => ['uuid'],
            'purpose' => ['required', Rule::enum(ConsentPurpose::class)],
            'validFrom' => ['sometimes', ...Timestamp::RULES],
            'validUntil' => ['required', ...Timestamp::RULES, 'after:now', 'after:validFrom', 'before_or_equal:+1 year'],
            'scopes' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'scopes.*' => ['array:recordKind,recordId,action'],
            'scopes.*.recordKind' => ['required_without:scopes.*.recordId', 'prohibits:scopes.*.recordId', Rule::enum(ClinicalRecordKind::class)],
            // A provider cannot name a record they have no right to know about.
            'scopes.*.recordId' => $patient
                ? ['uuid', Rule::exists('patient_records', 'id')->where('patient_id', $this->input('patientId'))]
                : ['prohibited'],
            'scopes.*.action' => ['required', Rule::enum(ConsentAction::class)],
            'requestId' => $patient ? ['sometimes', 'uuid'] : ['prohibited'],
            'confirmed' => $patient ? ['required', 'accepted'] : ['prohibited'],
        ];
    }

    /**
     * @return ConsentInput
     */
    public function terms(): array
    {
        return [
            'purpose' => (string) $this->validated('purpose'),
            'valid_from' => Timestamp::from($this, 'validFrom') ?? now(),
            'valid_until' => Timestamp::from($this, 'validUntil') ?? now(),
        ];
    }

    /**
     * Repeated entries count once.
     *
     * @return list<array{record_kind: string|null, record_id: string|null, action: string}>
     */
    public function scopes(): array
    {
        $scopes = [];
        /** @var array{recordKind?: string, recordId?: string, action: string} $scope */
        foreach ($this->validated('scopes') as $scope) {
            $row = ['record_kind' => $scope['recordKind'] ?? null, 'record_id' => isset($scope['recordId']) ? Str::lower($scope['recordId']) : null, 'action' => $scope['action']];
            $scopes[implode('|', $row)] = $row;
        }

        return array_values($scopes);
    }

    public function actor(): User
    {
        /** @var User */
        return $this->user();
    }
}
