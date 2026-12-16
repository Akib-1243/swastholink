<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Controllers;

use App\Modules\MedicationManagement\MedicationCatalog\Actions\CreateMedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Actions\UpdateMedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Enums\MedicationStatus;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Queries\MedicationCatalogQuery;
use App\Modules\MedicationManagement\MedicationCatalog\Requests\StoreMedicationCatalogRequest;
use App\Modules\MedicationManagement\MedicationCatalog\Requests\UpdateMedicationCatalogRequest;
use App\Modules\MedicationManagement\MedicationCatalog\Resources\MedicationCatalogResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class MedicationCatalogController
{
    public function __construct(private MedicationCatalogQuery $medications, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', Rule::enum(MedicationStatus::class)],
        ]);

        return Page::response($request, $this->medications->paginate($this->user($request), $filters, Page::size($request)), MedicationCatalogResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->medications->visibleTo($this->user($request))->findOrFail($id));
    }

    public function store(StoreMedicationCatalogRequest $request, CreateMedicationCatalog $create): JsonResponse
    {
        $medication = $create->handle($request);
        $this->audit->record($request, 'medication.create', 'medication', $medication->id);

        return $this->respond($request, $medication, 201);
    }

    public function update(UpdateMedicationCatalogRequest $request, string $id, UpdateMedicationCatalog $update): JsonResponse
    {
        $medication = MedicationCatalog::query()->findOrFail($id);
        $update->handle($request, $medication);
        $this->audit->record($request, 'medication.update', 'medication', $medication->id);

        return $this->respond($request, $medication);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, MedicationCatalog $medication, int $status = 200): JsonResponse
    {
        return response()->json((new MedicationCatalogResource($medication))->resolve($request), $status);
    }
}
