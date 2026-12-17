<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Policies;

use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an access order.
 *
 * The patient places the order and may cancel it while it is still open. The
 * provider that the order names accepts it and completes it, because only they
 * can supply what was ordered.
 */
final class AccessOrderPolicy
{
    public function __construct(
        private CapabilityResolver $capabilities,
        private ProviderAccess $providers,
    ) {}

    /** The order belongs to this patient's profile. */
    public function viewOwn(User $actor, AccessOrder $order): bool
    {
        return $order->patient_id === $this->ownPatientId($actor);
    }

    /** The actor may change the state of this order. */
    public function change(User $actor, AccessOrder $order): bool
    {
        return $this->serves($actor, $order) || $this->viewOwn($actor, $order);
    }

    /** Only the provider that serves the order may accept or complete it. */
    public function serve(User $actor, AccessOrder $order): bool
    {
        return $this->serves($actor, $order);
    }

    /** Only the patient who placed the order may cancel it. */
    public function cancel(User $actor, AccessOrder $order): bool
    {
        return $this->viewOwn($actor, $order);
    }

    private function serves(User $actor, AccessOrder $order): bool
    {
        if (in_array($order->workspace_id, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $order->workspace_id, 'workspace.manage');
    }

    private function ownPatientId(User $actor): ?string
    {
        return Patient::query()->where('user_id', $actor->id)->where('status', 'active')->value('id');
    }
}
