<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;

final class UpdateUserProfileInformation
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, User $user, string $name): User
    {
        $user->update(['name' => trim($name)]);
        $this->audit->record($request, 'account.profile.update', 'user', (string) $user->id, 'success', $user->id);

        return $user->refresh();
    }
}
