<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataTransformation\Controllers;

use App\Modules\Interoperability\DataExchange\Queries\ExchangeQuery;
use App\Modules\Interoperability\DataTransformation\Models\TransformationOutcome;
use App\Modules\Interoperability\DataTransformation\Resources\TransformationOutcomeResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class TransformationController
{
    public function show(Request $request, string $id, ExchangeQuery $exchanges): JsonResponse
    {
        $outcome = TransformationOutcome::query()->whereIn('exchange_id', $exchanges->managedBy($request->user())->select('id'))->findOrFail($id);

        return response()->json((new TransformationOutcomeResource($outcome))->resolve($request));
    }
}
