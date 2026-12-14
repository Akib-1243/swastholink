<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Models\VerificationRequest;

final class VerificationPolicy
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    public function view(User $user, VerificationRequest $request): bool
    {
        return $request->requested_by === $user->id
            || $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped');
    }

    public function review(User $user, VerificationRequest $request): bool
    {
        return $request->requested_by !== $user->id
            && $this->capabilities->hasPlatformCapability($user, 'verification.review');
    }
}
