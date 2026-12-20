<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Resources;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordSignature;
use Illuminate\Http\Request;

/** A signed record version: who signed, when, and the hash of what was signed. */
final class ClinicalRecordSignatureResource
{
    public function __construct(private ClinicalRecordSignature $signature) {}

    /**
     * @return array<string, mixed>
     */
    public function resolve(Request $request): array
    {
        $signer = $this->signature->signer;

        return [
            'id' => $this->signature->id,
            'recordId' => $this->signature->record_id,
            'recordVersion' => $this->signature->record_version,
            'signedBy' => [
                'id' => $this->signature->signed_by,
                'name' => $signer?->professional?->public_name ?? $signer?->name,
            ],
            'signedAt' => $this->signature->signed_at?->toIso8601ZuluString(),
            'contentHash' => $this->signature->content_hash,
        ];
    }
}
