<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Policies;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class TelehealthSessionPolicy
{
    public function __construct(private ConsentEvaluationService $consent) {}

    public function manage(User $actor, Consultation $consultation): bool
    {
        $record = $consultation->record();

        return $this->consent->mayWrite(
            $actor,
            $record->patient_id,
            $record->workspace_id,
            $record->record_kind,
            $record->id,
        );
    }
}
