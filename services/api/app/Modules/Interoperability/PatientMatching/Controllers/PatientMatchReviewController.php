<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Controllers;

use App\Modules\Interoperability\PatientMatching\Actions\CreatePatientMatchCandidate;
use App\Modules\Interoperability\PatientMatching\Actions\ReviewPatientMatch;
use App\Modules\Interoperability\PatientMatching\Models\PatientMatchReview;
use App\Modules\Interoperability\PatientMatching\Policies\PatientMatchReviewPolicy;
use App\Modules\Interoperability\PatientMatching\Queries\PatientMatchReviewQuery;
use App\Modules\Interoperability\PatientMatching\Requests\ReviewPatientMatchRequest;
use App\Modules\Interoperability\PatientMatching\Requests\StorePatientMatchCandidateRequest;
use App\Modules\Interoperability\PatientMatching\Resources\PatientMatchReviewResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The patient match review records of a workspace: list, read. */
final class PatientMatchReviewController
{
    public function __construct(
        private PatientMatchReviewQuery $records,
        private PatientMatchReviewPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, PatientMatchReviewResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    /** A manager of the system's workspace records a possible match for review. */
    public function storeCandidate(StorePatientMatchCandidateRequest $request, CreatePatientMatchCandidate $create): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add match reviews.');
        $this->policy->assertReferences($actor, ['external_system_id' => $request->validated('externalSystemId')], PatientMatchReviewPolicy::REFERENCES);
        $record = $create->handle($request->validated());
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'patient_match_review.create', 'patient_match_review', $record->id);

        return $this->respond($request, $record, 201);
    }

    /** A manager decides an open match; nothing is merged automatically. */
    public function review(ReviewPatientMatchRequest $request, ReviewPatientMatch $review, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record = $review->handle($actor, $record, $request->validated('decision'), $request->integer('version'));
        $this->audit->record($request, 'patient_match_review.review', 'patient_match_review', $record->id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): PatientMatchReview
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, PatientMatchReview $record, int $status = 200): JsonResponse
    {
        return response()->json((new PatientMatchReviewResource($record))->resolve($request), $status);
    }
}
