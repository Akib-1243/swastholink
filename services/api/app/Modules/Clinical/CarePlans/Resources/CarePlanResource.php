<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Resources;

use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin CarePlan
 */
final class CarePlanResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var CarePlan $plan */
        $plan = $this->resource;

        return [
            'title' => $plan->title,
            'goalText' => $plan->goal_text,
            'startsOn' => $plan->starts_on->toDateString(),
            'endsOn' => $plan->ends_on?->toDateString(),
            'status' => $plan->status->value,
        ];
    }
}
