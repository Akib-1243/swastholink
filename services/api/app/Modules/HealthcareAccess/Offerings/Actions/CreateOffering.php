<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Actions;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Offerings\Services\OfferingRules;
use App\Modules\Platform\Identity\Models\User;

/**
 * A manager of a workspace offers a catalogue service from it. It is a draft
 * until it is published, so patients do not see it half made.
 */
final class CreateOffering
{
    public function __construct(private OfferingRules $rules) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): ServiceOffering
    {
        $this->rules->assertManages($actor, $input['workspaceId']);
        $columns = $this->rules->columns($input);
        $this->rules->assertPlace($columns, $input['workspaceId']);
        abort_if(ServiceOffering::query()->where('workspace_id', $input['workspaceId'])->where('service_id', $input['serviceId'])
            ->where('professional_id', $columns['professional_id'] ?? null)->exists(), 409, 'The workspace already offers this service.');

        return ServiceOffering::query()->create($columns + [
            'service_id' => $input['serviceId'],
            'workspace_id' => $input['workspaceId'],
            'status' => 'active',
            'publication_status' => 'draft',
        ]);
    }
}
