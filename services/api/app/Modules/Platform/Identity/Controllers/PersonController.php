<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\Platform\Identity\Contracts\IdentityReader;
use App\Modules\Platform\Identity\Models\Person;
use App\Modules\Platform\Identity\Policies\PersonPolicy;
use App\Modules\Platform\Identity\Resources\PersonResource;
use App\Modules\Platform\Identity\Services\IdentityReconciliationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The person behind an account and their possible duplicate accounts. */
final class PersonController
{
    public function __construct(private IdentityReconciliationService $reconciliation, private IdentityReader $identities) {}

    public function show(Request $request, string $id, PersonPolicy $policy): JsonResponse
    {
        abort_unless($policy->view($request->user()), 403);
        abort_unless(ctype_digit($id), 404);

        return $this->present($request, Person::query()->findOrFail((int) $id));
    }

    public function reconcile(Request $request, string $id): JsonResponse
    {
        abort_unless(ctype_digit($id), 404);
        $duplicate = (int) $request->validate(['duplicateAccountId' => 'required|integer|min:1'])['duplicateAccountId'];

        return $this->present($request, $this->reconciliation->reconcile($request, (int) $id, $duplicate));
    }

    private function present(Request $request, Person $person): JsonResponse
    {
        return response()->json([
            ...(new PersonResource($person))->resolve($request),
            'participations' => $this->identities->participationKinds($person),
            'possibleDuplicates' => PersonResource::collection($this->reconciliation->possibleDuplicates($person))->resolve($request),
        ]);
    }
}
