<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Controllers;

use App\Modules\Clinical\PatientRecords\Queries\LongitudinalClinicalRecordQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Services\NormalizePatientPhoto;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class PatientPhotoController
{
    public function show(Request $request, string $id, LongitudinalClinicalRecordQuery $records, AuditService $audit): JsonResponse
    {
        $workspaceId = $request->validate(['workspaceId' => ['sometimes', 'uuid']])['workspaceId'] ?? null;
        $patient = Patient::query()->where('status', 'active')->findOrFail($id);
        $owner = $patient->user_id === $request->user()->getKey();
        if (! $owner || $workspaceId !== null) {
            abort_unless($workspaceId !== null && $records->readableBy($request->user(), $workspaceId)
                ->where('patient_records.patient_id', $id)->exists(), 404);
        }

        $photo = DB::table('patient_profile_photos')->where('patient_id', $id)->value('jpeg_base64');
        if ($photo !== null) {
            $audit->record($request, 'patient.photo.read', 'patient', $id, workspaceId: $workspaceId);
        }

        return response()->json(['jpegBase64' => $photo]);
    }

    public function store(Request $request, string $id, NormalizePatientPhoto $normalize, AuditService $audit): JsonResponse
    {
        $this->ownedBy($request, $id);
        $file = $request->validate(['photo' => ['required', 'file', 'mimetypes:image/jpeg,image/png', 'max:2048']])['photo'];
        $photo = $normalize->jpegBase64($file);

        DB::transaction(function () use ($request, $id, $photo, $audit): void {
            $this->ownedBy($request, $id, lock: true);
            DB::table('patient_profile_photos')->upsert(
                ['patient_id' => $id, 'jpeg_base64' => $photo], ['patient_id'], ['jpeg_base64']
            );
            $audit->record($request, 'patient.photo.update', 'patient', $id);
        });

        return response()->json(['jpegBase64' => $photo]);
    }

    public function destroy(Request $request, string $id, AuditService $audit): JsonResponse
    {
        DB::transaction(function () use ($request, $id, $audit): void {
            $this->ownedBy($request, $id, lock: true);
            if (DB::table('patient_profile_photos')->where('patient_id', $id)->delete() > 0) {
                $audit->record($request, 'patient.photo.remove', 'patient', $id);
            }
        });

        return response()->json(['jpegBase64' => null]);
    }

    private function ownedBy(Request $request, string $id, bool $lock = false): void
    {
        Patient::query()->where('user_id', $request->user()->getKey())
            ->where('status', 'active')->when($lock, fn ($query) => $query->lockForUpdate())->findOrFail($id);
    }
}
