<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Requests;

use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use App\Modules\Interoperability\ExternalSystems\Policies\IntegrationPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** For a new system and for a change. The key and adapter never change, because imported records depend on them. */
final class StoreIntegrationRequest extends FormRequest
{
    public function authorize(IntegrationPolicy $policy): bool
    {
        $actor = $this->user();
        if (! $actor instanceof User) {
            return false;
        }
        if ($this->isMethod('PATCH')) {
            return true; // The controller looks only among the systems the user manages.
        }
        $workspaceId = $this->input('workspaceId');

        return ! Str::isUuid($workspaceId) || $policy->manage($actor, $workspaceId);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('POST');

        return [
            'workspaceId' => $creating ? ['required', 'uuid'] : ['prohibited'],
            'name' => [$creating ? 'bail' : 'sometimes', 'required', 'string', 'max:150'],
            'systemKey' => $creating ? ['required', 'string', 'max:64', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/D'] : ['prohibited'],
            'adapterType' => $creating ? ['required', Rule::in(ExternalSystem::ADAPTERS)] : ['prohibited'],
            'version' => $creating ? ['prohibited'] : ['required', 'integer', 'min:1'],
            // Names the patient behind the other system's patient number. A null patient ends the mapping.
            // "uhid:" in front means the national health ID.
            'patientMappings' => $creating ? ['prohibited'] : ['sometimes', 'array', 'list', 'min:1', 'max:50'],
            'patientMappings.*' => ['array:externalPatientKey,patientId'],
            'patientMappings.*.externalPatientKey' => ['required', 'string', 'max:128', 'regex:/^(uhid:)?[A-Za-z0-9._\-]+$/D', 'distinct'],
            'patientMappings.*.patientId' => ['present', 'nullable', 'uuid'],
        ];
    }
}
