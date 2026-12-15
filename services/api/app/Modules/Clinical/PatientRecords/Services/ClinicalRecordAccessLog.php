<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Services;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Leaves a trace whenever someone other than the patient opens records. */
final class ClinicalRecordAccessLog
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  iterable<PatientRecord>  $records
     */
    public function opened(Request $request, iterable $records): void
    {
        DB::transaction(function () use ($request, $records): void {
            foreach ($records as $record) {
                if ($record->patient?->user_id !== $request->user()?->getKey()) {
                    $this->audit->record($request, 'clinical.record.access', 'clinical_record', $record->id, workspaceId: $record->workspace_id);
                }
            }
        });
    }
}
