<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\Clinical\Procedures\Models\Procedure;

/**
 * @mixin Procedure
 */
final class ProcedureResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Procedure $procedure */
        $procedure = $this->resource;

        return [
            'encounterId' => $procedure->encounter_id,
            'codeSystem' => $procedure->code_system,
            'code' => $procedure->code,
            'display' => $procedure->display,
            'performedAt' => $procedure->performed_at->toIso8601ZuluString(),
            'performedBy' => $procedure->performed_by,
            'outcome' => $procedure->outcome,
            'status' => $procedure->status->value,
        ];
    }
}
