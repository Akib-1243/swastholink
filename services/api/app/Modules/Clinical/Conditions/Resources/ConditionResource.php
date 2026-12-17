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
            'codeSystem' => $condition->code_system,
            'code' => $condition->code,
            'display' => $condition->display,
            'onsetOn' => $condition->onset_on?->toDateString(),
            'resolvedOn' => $condition->resolved_on?->toDateString(),
            'clinicalStatus' => $condition->clinical_status->value,
        ];
    }
}
