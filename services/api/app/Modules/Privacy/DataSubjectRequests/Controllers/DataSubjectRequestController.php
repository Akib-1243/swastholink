<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Controllers;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Requests\StoreDataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Resources\DataSubjectRequestResource;
use App\Modules\Privacy\DataSubjectRequests\Services\DataSubjectRequestService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The data-subject requests of the signed-in account.
 *
 * The owner is always the signed-in account. A body that names another
 * account is refused rather than silently ignored.
 */
final class DataSubjectRequestController
{
    public function __construct(private DataSubjectRequestService $requests, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', 'in:open,in_progress,resolved,rejected'],
            'requestType' => ['sometimes', 'nullable', 'in:access,correction,deletion,restriction,portability'],
        ]);

        $page = $this->requests->paginate(
            $request->user(),
            Page::size($request),
            $filters['status'] ?? null,
            $filters['requestType'] ?? null,
        );

        return Page::response($request, $page, DataSubjectRequestResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->requests->find($request->user(), $id));
    }

    public function store(StoreDataSubjectRequest $request): JsonResponse
    {
        $user = $request->user();

        // The body may name the owner, but only the signed-in account may raise one.
        $named = $request->validated('userId');
        abort_if($named !== null && (int) $named !== (int) $user->id, 403, 'You may only raise requests for yourself.');

        $patientId = $request->validated('patientId');
        if ($patientId !== null) {
            // The patient must belong to the signed-in account.
            $owned = Patient::query()->where('id', $patientId)->where('user_id', $user->id)->exists();
            abort_if(! $owned, 403, 'You may only request your own data.');
        }

        $subjectRequest = DataSubjectRequest::query()->create([
            'user_id' => $user->id,
            'patient_id' => $patientId,
            'request_type' => $request->validated('requestType'),
            'status' => 'open',
            'note' => $request->validated('note'),
        ]);

        $this->audit->record($request, 'privacy.data_subject_request.create', 'data_subject_request', $subjectRequest->id);

        return $this->respond($request, $subjectRequest->refresh(), 201);
    }

    private function respond(Request $request, DataSubjectRequest $subjectRequest, int $status = 200): JsonResponse
    {
        return response()->json((new DataSubjectRequestResource($subjectRequest))->resolve($request), $status);
    }
}
