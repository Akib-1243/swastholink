<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Controllers;

use App\Modules\CareDelivery\Consultations\Requests\ListConsultationsRequest;
use App\Modules\CareDelivery\Consultations\Resources\ConsultationResource;
use App\Modules\CareDelivery\Consultations\Services\ConsultationScope;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** A patient's consultation history, and a professional's own sessions. */
final class ConsultationController
{
    public function index(ListConsultationsRequest $request, ConsultationScope $scope): JsonResponse
    {
        $page = $scope->paginate($request, $request->user(), $request->validated('status'));

        return Page::response($request, $page, ConsultationResource::class);
    }

    public function show(Request $request, ConsultationScope $scope, string $id): JsonResponse
    {
        $consultation = $scope->find($request, $request->user(), $id);

        return response()->json((new ConsultationResource($consultation))->resolve($request));
    }
}
