<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Controllers;

use App\Modules\MedicalResponse\PrehospitalCare\Actions\AmendPrehospitalRecord;
use App\Modules\MedicalResponse\PrehospitalCare\Actions\CreatePrehospitalRecord;
use App\Modules\MedicalResponse\PrehospitalCare\Models\PrehospitalRecord;
use App\Modules\MedicalResponse\PrehospitalCare\Policies\PrehospitalRecordPolicy;
use App\Modules\MedicalResponse\PrehospitalCare\Queries\PrehospitalRecordQuery;
use App\Modules\MedicalResponse\PrehospitalCare\Requests\AmendPrehospitalRecordRequest;
use App\Modules\MedicalResponse\PrehospitalCare\Requests\StorePrehospitalRecordRequest;
use App\Modules\MedicalResponse\PrehospitalCare\Resources\PrehospitalRecordResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The prehospital record records of a workspace: list, read, create. */
final class PrehospitalRecordController
{
    public function __construct(
        private PrehospitalRecordQuery $records,
        private PrehospitalRecordPolicy $policy,
        private CreatePrehospitalRecord $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'prehospital_record.read', 'prehospital_record', $record->id);
        }

        return Page::response($request, $page, PrehospitalRecordResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'prehospital_record.read', 'prehospital_record', $record->id);

        return $this->respond($request, $record);
    }

    public function store(StorePrehospitalRecordRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add prehospital record records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), PrehospitalRecordPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'prehospital_record.create', 'prehospital_record', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Corrects the record; consent is checked and the replaced text is kept. */
    public function amend(AmendPrehospitalRecordRequest $request, AmendPrehospitalRecord $amend, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record = $amend->handle($actor, $record, $request->validated());
        $this->audit->record($request, 'prehospital_record.amend', 'prehospital_record', $record->id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): PrehospitalRecord
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, PrehospitalRecord $record, int $status = 200): JsonResponse
    {
        return response()->json((new PrehospitalRecordResource($record))->resolve($request), $status);
    }
}
