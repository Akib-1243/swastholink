<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CarePrograms\Actions\ChangeCareProgramStatus;
use App\Modules\CareDelivery\CarePrograms\Actions\CreateCareProgram;
use App\Modules\CareDelivery\CarePrograms\Enums\CareProgramStatus;
use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use App\Modules\CareDelivery\CarePrograms\Queries\CareProgramQuery;
use App\Modules\CareDelivery\CarePrograms\Requests\StoreCareProgramRequest;
use App\Modules\CareDelivery\CarePrograms\Resources\CareProgramResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** A program holds nothing about a patient, so a manager of the workspace decides and no consent is needed. */
final class CareProgramController
{
    public function __construct(private CareProgramQuery $programs, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(CareProgramStatus::class)],
        ]);

        return Page::response($request, $this->programs->paginate($this->user($request), $filters, Page::size($request)), CareProgramResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->programs->visibleTo($this->user($request))->findOrFail($id));
    }

    public function store(StoreCareProgramRequest $request, CreateCareProgram $create): JsonResponse
    {
        $program = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'care_program.create', 'care_program', $program->id, workspaceId: $program->workspace_id);

        return $this->respond($request, $program, 201);
    }

    public function activate(ChangeCareStatusRequest $request, string $id, ChangeCareProgramStatus $change): JsonResponse
    {
        $program = $this->programs->visibleTo($this->user($request))->findOrFail($id);
        $change->handle($request, $this->user($request), $program, CareProgramStatus::Active);
        $this->audit->record($request, 'care_program.activate', 'care_program', $program->id, workspaceId: $program->workspace_id);

        return $this->respond($request, $program);
    }

    public function close(ChangeCareStatusRequest $request, string $id, ChangeCareProgramStatus $change): JsonResponse
    {
        $program = $this->programs->visibleTo($this->user($request))->findOrFail($id);
        $change->handle($request, $this->user($request), $program, CareProgramStatus::Closed);
        $this->audit->record($request, 'care_program.close', 'care_program', $program->id, workspaceId: $program->workspace_id);

        return $this->respond($request, $program);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, CareProgram $program, int $status = 200): JsonResponse
    {
        return response()->json((new CareProgramResource($program))->resolve($request), $status);
    }
}
