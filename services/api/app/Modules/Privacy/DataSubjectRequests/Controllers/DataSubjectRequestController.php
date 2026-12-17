<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Controllers;

use App\Modules\Privacy\DataSubjectRequests\Actions\CreateDataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Actions\ResolveDataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestType;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use App\Modules\Privacy\DataSubjectRequests\Policies\DataSubjectRequestPolicy;
use App\Modules\Privacy\DataSubjectRequests\Queries\DataSubjectRequestQuery;
use App\Modules\Privacy\DataSubjectRequests\Requests\ResolveDataSubjectRequestRequest;
use App\Modules\Privacy\DataSubjectRequests\Requests\StoreDataSubjectRequestRequest;
use App\Modules\Privacy\DataSubjectRequests\Resources\DataSubjectRequestResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DataSubjectRequestController
{
    public function __construct(
        private DataSubjectRequestQuery $requests,
        private DataSubjectRequestPolicy $policy,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'requestType' => ['sometimes', 'nullable', Rule::enum(DataRequestType::class)],
            'status' => ['sometimes', 'nullable', Rule::enum(DataRequestStatus::class)],
        ]);

        return Page::response($request, $this->requests->paginate($request->user(), $filters, Page::size($request)), DataSubjectRequestResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->requests->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreDataSubjectRequestRequest $request, CreateDataSubjectRequest $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    /** The request is answered and closed. */
    public function complete(ResolveDataSubjectRequestRequest $request, string $id, ResolveDataSubjectRequest $resolve): JsonResponse
    {
        abort_unless($this->policy->answer($request->user()), 403, 'You may not answer a data request.');

        $data = $this->requests->find($request->user(), $id);
        $resolve->handle($request, $data, DataRequestStatus::Completed, $request->reasonCode());

        return $this->respond($request, $data);
    }

    /** The request is refused, with the reason. */
    public function refuse(ResolveDataSubjectRequestRequest $request, string $id, ResolveDataSubjectRequest $resolve): JsonResponse
    {
        abort_unless($this->policy->answer($request->user()), 403, 'You may not answer a data request.');

        $data = $this->requests->find($request->user(), $id);
        $resolve->handle($request, $data, DataRequestStatus::Refused, $request->reasonCode());

        return $this->respond($request, $data);
    }

    private function respond(Request $request, DataSubjectRequest $data, int $status = 200): JsonResponse
    {
        return response()->json((new DataSubjectRequestResource($data))->resolve($request), $status);
    }
}
