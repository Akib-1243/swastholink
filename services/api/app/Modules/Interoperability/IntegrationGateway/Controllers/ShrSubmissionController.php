<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Controllers;

use App\Modules\Interoperability\IntegrationGateway\Enums\ShrSubmissionStatus;
use App\Modules\Interoperability\IntegrationGateway\Models\ShrSubmission;
use App\Modules\Interoperability\IntegrationGateway\Policies\ShrSubmissionPolicy;
use App\Modules\Interoperability\IntegrationGateway\Queries\ShrSubmissionQuery;
use App\Modules\Interoperability\IntegrationGateway\Resources\ShrSubmissionResource;
use App\Modules\Interoperability\IntegrationGateway\Services\ShrConnector;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Outbound Shared Health Record connector (gap G-20): connector status, the submissions ledger, and sending a
 * patient's records. Everything is refused with 503 while the connector is disabled.
 */
final class ShrSubmissionController
{
    public function __construct(
        private ShrSubmissionQuery $records,
        private ShrSubmissionPolicy $policy,
        private ShrConnector $connector,
        private AuditService $audit,
    ) {}

    /** Whether the outbound SHR connector is switched on. Reads nothing of any patient. */
    public function status(): JsonResponse
    {
        return response()->json($this->connector->status());
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ShrSubmissionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** Sends a patient's records from one workspace to the SHR (gap G-20). */
    public function store(Request $request): JsonResponse
    {
        $this->connector->assertReady();
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not send records to the SHR.');

        $input = $request->validate([
            'workspaceId' => ['required', 'uuid'],
            'patientId' => ['required', 'uuid', Rule::exists('patients', 'id')],
        ]);

        $submission = ShrSubmission::query()->create([
            'workspace_id' => $input['workspaceId'],
            'patient_id' => $input['patientId'],
            'requested_by' => $actor->id,
            'status' => ShrSubmissionStatus::Pending,
            'attempts' => 0,
            'resource_count' => 0,
        ]);

        // Checked after the insert, inside the transaction, so a row placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $submission), 403, 'You may not send records from that workspace.');

        $submission = $this->connector->send($submission);
        $this->audit->record($request, 'shr_submission.create', 'shr_submission', $submission->id, workspaceId: $submission->workspace_id);

        return $this->respond($request, $submission, 201);
    }

    /** Tries a failed submission again (gap G-20). */
    public function retry(Request $request, string $id): JsonResponse
    {
        $this->connector->assertReady();
        $actor = $this->user($request);
        $submission = $this->records->visibleTo($actor)->findOrFail($id);
        abort_unless($this->policy->mayManage($actor, $submission), 403, 'You may not retry this submission.');
        abort_unless($submission->status === ShrSubmissionStatus::Failed, 409, 'Only a failed submission can be tried again.');

        $submission = $this->connector->send($submission);
        $this->audit->record($request, 'shr_submission.retry', 'shr_submission', $submission->id, workspaceId: $submission->workspace_id);

        return $this->respond($request, $submission);
    }

    private function find(Request $request, string $id): ShrSubmission
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ShrSubmission $submission, int $status = 200): JsonResponse
    {
        return response()->json((new ShrSubmissionResource($submission))->resolve($request), $status);
    }
}
