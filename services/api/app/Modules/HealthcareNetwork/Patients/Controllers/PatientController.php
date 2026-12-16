<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Controllers;

use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\HealthcareNetwork\Patients\Requests\EnrollPatientRequest;
use App\Modules\HealthcareNetwork\Patients\Requests\UpdatePatientRequest;
use App\Modules\HealthcareNetwork\Patients\Resources\PatientResource;
use App\Modules\HealthcareNetwork\Patients\Services\PatientEnrollmentService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PatientController
{
    public function __construct(
        private PatientQuery $patients,
        private PatientEnrollmentService $enrollment,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => 'sometimes|uuid', 'search' => ['sometimes', 'nullable', 'string', 'max:100']]);

        return Page::response($request, $this->patients->paginate($request->user(), $filters['search'] ?? null, Page::size($request), $filters['workspaceId'] ?? null), PatientResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->patient($request, $id);
    }

    /** Creates the signed-in user's own profile, exactly as onboarding does. */
    public function store(EnrollPatientRequest $request): JsonResponse
    {
        /** @var array{displayName: string, birthDate?: string|null, administrativeGender?: string|null} $data */
        $data = $request->validated();
        $patient = $this->enrollment->enroll($request->user(), $data);
        $this->audit->record($request, 'patient.create', 'patient', $patient->id);

        return $this->patient($request, $patient->id, 201);
    }

    public function update(UpdatePatientRequest $request, string $id): JsonResponse
    {
        $this->patients->visibleTo($request->user())->findOrFail($id)
            ->changeAtVersion($request->integer('version'), $request->attributesToSave());
        $this->audit->record($request, 'patient.update', 'patient', $id);

        return $this->patient($request, $id);
    }

    private function patient(Request $request, string $id, int $status = 200): JsonResponse
    {
        $workspace = $request->isMethod('GET') ? ($request->validate(['workspaceId' => 'sometimes|uuid'])['workspaceId'] ?? null) : null;
        $patient = $this->patients->visibleTo($request->user(), $workspace)->findOrFail($id);

        return response()->json((new PatientResource($patient))->resolve($request), $status);
    }
}
