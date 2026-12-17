<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\PersonalHealth\PreventiveHealth\Models\PreventiveHealthPlan;

final class PreventiveHealthPlanResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var PreventiveHealthPlan $plan */
        $plan = $this->resource;

        return [
            'patientId' => $plan->patient_id,
            'workspaceId' => $plan->workspace_id,
            'interventionCode' => $plan->intervention_code,
            'title' => $plan->title,
            'dueOn' => $plan->due_on?->toDateString(),
            'completedRecordId' => $plan->completed_record_id,
        ];
    }
}
