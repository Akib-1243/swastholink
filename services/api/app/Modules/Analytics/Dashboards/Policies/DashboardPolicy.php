<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Dashboards\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/** Who sees which dashboard: a patient sees only their own; the admin one needs admin entry. */
final class DashboardPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The signed-in person's active patient profile, or 404 when they have none. */
    public function ownPatientId(User $actor): string
    {
        $patientId = DB::table('patients')->where('user_id', $actor->id)->where('status', 'active')->value('id');
        abort_unless(is_string($patientId), 404);

        return $patientId;
    }

    public function assertAdmin(User $actor): void
    {
        abort_unless($this->capabilities->hasPlatformCapability($actor, 'admin.enter'), 403, 'You may not open the admin dashboard.');
    }
}
