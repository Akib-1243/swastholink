<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Actions;

use App\Modules\HealthcareNetwork\Professions\Models\Profession;
use App\Modules\HealthcareNetwork\Professions\Requests\UpdateProfessionRequest;
use App\Modules\Platform\Audit\Services\AuditService;

/** Call inside a transaction. */
final class UpdateProfession
{
    public function __construct(private AuditService $audit) {}

    public function handle(UpdateProfessionRequest $request, Profession $profession): void
    {
        $profession->changeAtVersion($request->integer('version'), $request->columns());
        $this->audit->record($request, 'profession.update', 'profession', $profession->id);
    }
}
