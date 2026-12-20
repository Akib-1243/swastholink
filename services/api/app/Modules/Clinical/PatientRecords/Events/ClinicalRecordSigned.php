<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Events;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordSignature;
use Illuminate\Foundation\Events\Dispatchable;

/** A clinician signed one version of a clinical record. */
final class ClinicalRecordSigned
{
    use Dispatchable;

    public function __construct(public ClinicalRecordSignature $signature) {}
}
