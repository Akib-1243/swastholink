<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Controllers;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordContents;
use App\Modules\HealthcareNetwork\Patients\Queries\PatientQuery;
use App\Modules\HealthcareNetwork\Patients\Resources\PatientResource;
use App\Modules\PersonalHealth\HealthTimeline\Resources\HealthRecordResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Modules\Privacy\RecordSharing\Actions\CreateShareLink;
use App\Modules\Privacy\RecordSharing\Actions\RevokeShareLink;
use App\Modules\Privacy\RecordSharing\Models\ShareLink;
use App\Modules\Privacy\RecordSharing\Queries\ShareLinkQuery;
use App\Modules\Privacy\RecordSharing\Requests\StoreShareLinkRequest;
use App\Modules\Privacy\RecordSharing\Resources\ShareLinkResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ShareLinkController
{
    public function __construct(private ShareLinkQuery $shares, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['consentId' => ['sometimes', 'nullable', 'uuid']]);

        return Page::response($request, $this->shares->paginate($request->user(), $filters['consentId'] ?? null, Page::size($request)), ShareLinkResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreShareLinkRequest $request, CreateShareLink $action): JsonResponse
    {
        [$share, $token] = $action->handle($request);
        $this->audit->record($request, 'record.share.create', 'record_share', $share->id);

        return $this->respond($request, $this->find($request, $share->id), 201, ['token' => $token]);
    }

    public function revoke(Request $request, string $id, RevokeShareLink $action): JsonResponse
    {
        $share = $this->find($request, $id);
        $action->handle($share);
        $this->audit->record($request, 'record.share.revoke', 'record_share', $id);

        return $this->respond($request, $share);
    }

    /**
     * The named provider opens the share. The token is not enough: the consent is checked again each time.
     * It travels in the body, so it stays out of server logs.
     */
    public function resolve(Request $request, ConsentEvaluationService $consents, PatientQuery $patients,
        ClinicalRecordContents $contents, ClinicalRecordAccessLog $log): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:64', 'alpha_num:ascii']]);
        $share = $this->shares->openedBy($request->user(), $data['token']);
        abort_if($share?->consent === null, 404, 'This share does not exist, has ended or is for someone else.');

        $records = $consents->coveredBy($share->consent)->current()
            ->whereIn('patient_records.id', $share->records()->reorder()->select('record_id'))
            ->with(PatientRecord::SHOWN_WITH)->orderByDesc('event_at')->orderBy('id')->get();
        $contents->load($records);
        $log->opened($request, $records);
        $this->audit->record($request, 'record.share.open', 'record_share', $share->id);

        return response()->json([
            'patient' => (new PatientResource($patients->sharingWith($request->user(), $share->consent->patient_id)))->resolve($request),
            'purpose' => $share->consent->purpose->value,
            'expiresAt' => $share->expires_at->toIso8601ZuluString(),
            'records' => HealthRecordResource::collection($records)->resolve($request),
        ]);
    }

    private function find(Request $request, string $id): ShareLink
    {
        return $this->shares->madeBy($request->user())->findOrFail($id);
    }

    /**
     * @param  array<string, string>  $extra
     */
    private function respond(Request $request, ShareLink $share, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json([...(new ShareLinkResource($share))->resolve($request), ...$extra], $status);
    }
}
