<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Actions;

use App\Modules\HealthcareNetwork\Professions\Models\Profession;
use App\Modules\HealthcareNetwork\Professions\Requests\StoreProfessionRequest;
use App\Modules\Platform\Audit\Services\AuditService;

/** Call inside a transaction. */
final class CreateProfession
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreProfessionRequest $request): Profession
    {
        $profession = Profession::query()->create($request->columns());
        $this->audit->record($request, 'profession.create', 'profession', $profession->id);

        return $profession;
    }
}
