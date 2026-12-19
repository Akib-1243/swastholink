<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Controllers;

use App\Modules\Governance\Compliance\Actions\CreateComplianceAssessment;
use App\Modules\Governance\Compliance\Models\ComplianceAssessment;
use App\Modules\Governance\Compliance\Policies\ComplianceAssessmentPolicy;
use App\Modules\Governance\Compliance\Queries\ComplianceAssessmentQuery;
use App\Modules\Governance\Compliance\Requests\StoreComplianceAssessmentRequest;
use App\Modules\Governance\Compliance\Requests\UpdateComplianceAssessmentRequest;
use App\Modules\Governance\Compliance\Resources\ComplianceAssessmentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The compliance assessment records of a workspace: list, read, create, change. */
final class ComplianceAssessmentController
{
    public function __construct(
        private ComplianceAssessmentQuery $records,
        private ComplianceAssessmentPolicy $policy,
        private CreateComplianceAssessment $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ComplianceAssessmentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreComplianceAssessmentRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add compliance assessment records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ComplianceAssessmentPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'compliance_assessment.create', 'compliance_assessment', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateComplianceAssessmentRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ComplianceAssessmentPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'compliance_assessment.update', 'compliance_assessment', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ComplianceAssessment
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ComplianceAssessment $record, int $status = 200): JsonResponse
    {
        return response()->json((new ComplianceAssessmentResource($record))->resolve($request), $status);
    }
}
