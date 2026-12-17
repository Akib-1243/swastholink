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
            'display' => $procedure->display,
            'clinicalStatus' => $procedure->clinical_status->value,
            'codingSystem' => $procedure->coding_system,
            'code' => $procedure->code,
            'note' => $procedure->note,
        ];
    }
}
