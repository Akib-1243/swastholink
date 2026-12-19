<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Controllers;

use App\Modules\Finance\Charges\Enums\ChargeStatus;
use App\Modules\Finance\Charges\Models\Charge;
use App\Modules\Finance\Charges\Policies\ChargePolicy;
use App\Modules\Finance\Charges\Resources\ChargeResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The approved state changes of a charges. */
final class ChargeController
{
    public function __construct(
        private ChargePolicy $policy,
        private AuditService $audit,
    ) {}

    /** The record is voided. */
    public function void(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->manage($user, $record), 403, 'You may not change this record.');
        $reasonCode = $request->validate(['reasonCode' => ['required', 'string', 'max:64']])['reasonCode'];
        $record->step($request->integer('version'), ChargeStatus::Voided, fn (): array => [
            'void_reason_code' => $reasonCode,
        ]);
        $this->audit->record($request, 'charge.void', 'charge', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Charge
    {
        /** @var User $user */
        $user = $request->user();

        return Charge::query()
            ->whereIn('workspace_id', $this->policy->readableWorkspaceIds($user))
            ->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Charge $record, int $status = 200): JsonResponse
    {
        return response()->json((new ChargeResource($record))->resolve($request), $status);
    }
}
