<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Controllers;

use App\Modules\HealthcareNetwork\Professions\Actions\CreateProfession;
use App\Modules\HealthcareNetwork\Professions\Actions\UpdateProfession;
use App\Modules\HealthcareNetwork\Professions\Models\Profession;
use App\Modules\HealthcareNetwork\Professions\Queries\ProfessionQuery;
use App\Modules\HealthcareNetwork\Professions\Requests\StoreProfessionRequest;
use App\Modules\HealthcareNetwork\Professions\Requests\UpdateProfessionRequest;
use App\Modules\HealthcareNetwork\Professions\Resources\ProfessionResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ProfessionController
{
    public function __construct(private ProfessionQuery $professions) {}

    public function index(Request $request): JsonResponse
    {
        return Page::response($request, $this->professions->paginate($request, $request->user()), ProfessionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->professions->find($request->user(), $id));
    }

    public function store(StoreProfessionRequest $request, CreateProfession $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateProfessionRequest $request, string $id, UpdateProfession $update): JsonResponse
    {
        $profession = $this->professions->find($request->user(), $id);
        $update->handle($request, $profession);

        return $this->respond($request, $profession);
    }

    private function respond(Request $request, Profession $profession, int $status = 200): JsonResponse
    {
        return response()->json((new ProfessionResource($profession))->resolve($request), $status);
    }
}
