<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Modules\SharedServices\DocumentManagement\Policies\DocumentPolicy;
use Illuminate\Database\Eloquent\Builder;

final class DocumentAccessService
{
    public function __construct(private DocumentPolicy $policy) {}

    public function patientFor(User $actor): Patient
    {
        $patient = Patient::query()->where('user_id', $actor->id)->first();
        abort_unless($patient && $this->policy->access($actor, $patient), 403, 'An active patient profile is required.');

        return $patient;
    }

    /** @return Builder<Document> */
    public function ownedBy(User $actor): Builder
    {
        return Document::query()->where('patient_id', $this->patientFor($actor)->id);
    }
}
