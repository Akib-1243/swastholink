<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Controllers;

use App\Modules\Finance\Coverage\Actions\CreateInsuranceCoverage;
use App\Modules\Finance\Coverage\Models\InsuranceCoverage;
use App\Modules\Finance\Coverage\Policies\InsuranceCoveragePolicy;
use App\Modules\Finance\Coverage\Queries\InsuranceCoverageQuery;
use App\Modules\Finance\Coverage\Requests\StoreInsuranceCoverageRequest;
use App\Modules\Finance\Coverage\Requests\UpdateInsuranceCoverageRequest;
use App\Modules\Finance\Coverage\Resources\InsuranceCoverageResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The insurance coverage records of a workspace: list, read, create, change. */
final class InsuranceCoverageController
{
    public function __construct(
        private InsuranceCoverageQuery $records,
        private InsuranceCoveragePolicy $policy,
        private CreateInsuranceCoverage $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'insurance_coverage.read', 'insurance_coverage', $record->id);
        }

        return Page::response($request, $page, InsuranceCoverageResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'insurance_coverage.read', 'insurance_coverage', $record->id);

        return $this->respond($request, $record);
    }

    public function store(StoreInsuranceCoverageRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add insurance coverage records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), InsuranceCoveragePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'insurance_coverage.create', 'insurance_coverage', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateInsuranceCoverageRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, InsuranceCoveragePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'insurance_coverage.update', 'insurance_coverage', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): InsuranceCoverage
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, InsuranceCoverage $record, int $status = 200): JsonResponse
    {
        return response()->json((new InsuranceCoverageResource($record))->resolve($request), $status);
    }
}
