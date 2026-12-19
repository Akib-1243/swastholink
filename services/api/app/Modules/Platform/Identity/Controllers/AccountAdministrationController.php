<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Policies\AccountPolicy;
use App\Modules\Platform\Identity\Queries\AccountDirectoryQuery;
use App\Modules\Platform\Identity\Resources\AccountResource;
use App\Modules\Platform\Identity\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class AccountAdministrationController
{
    public function __construct(private AccountPolicy $policy, private AccountService $accounts, private AccountDirectoryQuery $directory) {}

    public function index(Request $request): JsonResponse
    {
        abort_unless($this->policy->directory($request->user()), 403);
        $filters = $request->validate(['q' => 'sometimes|nullable|string|max:100', 'status' => ['sometimes', Rule::enum(AccountStatus::class)]]);
        $page = $this->directory->paginate($filters['q'] ?? null, $filters['status'] ?? null, min(50, max(1, $request->integer('perPage', 20))));

        return response()->json(['data' => AccountResource::collection($page->items())->resolve($request),
            'meta' => ['total' => $page->total(), 'page' => $page->currentPage(), 'perPage' => $page->perPage()]]);
    }

    public function show(Request $request, string $id): AccountResource
    {
        abort_unless($this->policy->directory($request->user()) && Str::isUuid($id), 403);

        return new AccountResource(User::query()->findOrFail($id));
    }

    public function transition(Request $request, string $id): AccountResource
    {
        abort_unless(Str::isUuid($id), 404);
        $data = $request->validate(['reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)]]);
        $next = $request->routeIs('accounts.suspend') ? AccountStatus::Suspended : AccountStatus::Active;

        return new AccountResource($this->accounts->transition($request, $id, $next, $data['reasonCode']));
    }
}
