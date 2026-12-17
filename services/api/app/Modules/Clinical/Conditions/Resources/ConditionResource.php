<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Conditions\Resources;

use App\Modules\Clinical\Conditions\Models\Condition;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Condition
 */
final class ConditionResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Condition $condition */
        $condition = $this->resource;

        return [
            'display' => $condition->display,
            'clinicalStatus' => $condition->clinical_status->value,
            'codingSystem' => $condition->coding_system,
            'code' => $condition->code,
            'onsetDate' => $condition->onset_date,
            'note' => $condition->note,
        ];
    }
}
