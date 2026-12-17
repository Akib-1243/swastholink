<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Controllers;

use App\Modules\Governance\ClinicalSafety\Actions\CreateClinicalSafetyCase;
use App\Modules\Governance\ClinicalSafety\Enums\ClinicalSafetyCaseStatus;
use App\Modules\Governance\ClinicalSafety\Models\ClinicalSafetyCase;
use App\Modules\Governance\ClinicalSafety\Policies\ClinicalSafetyCasePolicy;
use App\Modules\Governance\ClinicalSafety\Queries\ClinicalSafetyCaseQuery;
use App\Modules\Governance\ClinicalSafety\Requests\StoreClinicalSafetyCaseRequest;
use App\Modules\Governance\ClinicalSafety\Requests\SubmitClinicalSafetyCaseRequest;
use App\Modules\Governance\ClinicalSafety\Resources\ClinicalSafetyCaseResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class ClinicalSafetyCaseController
{
    public function __construct(private ClinicalSafetyCaseQuery $cases, private ClinicalSafetyCasePolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ClinicalSafetyCaseStatus::class)],
        ]);

        return Page::response($request, $this->cases->paginate($this->user($request), $filters, Page::size($request)), ClinicalSafetyCaseResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreClinicalSafetyCaseRequest $request, CreateClinicalSafetyCase $create): JsonResponse
    {
        $case = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'clinical_safety_case.create', 'clinical_safety_case', $case->id, workspaceId: $case->workspace_id);

        return $this->respond($request, $case, 201);
    }

    /** The writer hands it over for approval. */
    public function submit(SubmitClinicalSafetyCaseRequest $request, string $id): JsonResponse
    {
        $case = $this->find($request, $id);
        abort_unless($case->written_by === $this->user($request)->id && $this->policy->write($this->user($request), $case->workspace_id), 403);
        $case->step($request->integer('version'), ClinicalSafetyCaseStatus::InReview, function () use ($request, $case): array {
            $mitigation = $request->validated('mitigation') ?? $case->mitigation;
            if ($mitigation === null) {
                throw ValidationException::withMessages(['mitigation' => ['Write what is done against the hazard.']]);
            }

            return ['mitigation' => $mitigation];
        });
        $this->audit->record($request, 'clinical_safety_case.submit', 'clinical_safety_case', $case->id, workspaceId: $case->workspace_id);

        return $this->respond($request, $case);
    }

    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $case = $this->find($request, $id);
        abort_unless($this->policy->approve($this->user($request), $case), 403, 'A manager who did not write the case approves it.');
        $case->step($request->integer('version'), ClinicalSafetyCaseStatus::Approved, fn (): array => ['approved_by' => $this->user($request)->id, 'approved_at' => now()]);
        $this->audit->record($request, 'clinical_safety_case.approve', 'clinical_safety_case', $case->id, workspaceId: $case->workspace_id);

        return $this->respond($request, $case);
    }

    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $case = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $case->workspace_id), 403);
        $case->step($request->integer('version'), ClinicalSafetyCaseStatus::Closed);
        $this->audit->record($request, 'clinical_safety_case.close', 'clinical_safety_case', $case->id, workspaceId: $case->workspace_id);

        return $this->respond($request, $case);
    }

    private function find(Request $request, string $id): ClinicalSafetyCase
    {
        return $this->cases->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ClinicalSafetyCase $case, int $status = 200): JsonResponse
    {
        return response()->json((new ClinicalSafetyCaseResource($case))->resolve($request), $status);
    }
}
