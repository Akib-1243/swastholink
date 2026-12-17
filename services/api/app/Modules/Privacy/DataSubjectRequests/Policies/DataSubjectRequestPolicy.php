<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;

/**
 * Who may answer a data-subject request.
 *
 * A person may read their own requests. Answering one is a different job: it
 * decides the outcome of the request, so it belongs to the staff who handle
 * privacy requests.
 */
final class DataSubjectRequestPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The account may read this request because it raised it. */
    public function viewOwn(User $actor, DataSubjectRequest $data): bool
    {
        return $data->user_id === $actor->id;
    }

    /** The account may answer a data-subject request. */
    public function answer(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'retention.manage');
    }
}
