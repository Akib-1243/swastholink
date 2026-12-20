<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

final class SessionService
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    /**
     * Starts the signed-in session for a user who has passed every sign-in step (password, and MFA when enrolled).
     *
     * @return array<string, mixed>
     */
    public function signIn(Request $request, User $user): array
    {
        $request->session()->flush();
        Auth::guard('web')->login($user);
        $now = now()->timestamp;
        // Signing in counts as a recent password confirmation for the `fresh` middleware.
        // Revoking other sessions still requires POST /auth/confirm-password after acting-as.
        $request->session()->put([
            'session_epoch' => $user->session_epoch,
            'authenticated_at' => $now,
            'last_authenticated_activity' => $now,
            'auth.password_confirmed_at' => $now,
        ]);

        return $this->build($request, $user);
    }

    public function ensureRevocationHandle(Request $request): string
    {
        $handle = $request->session()->get('revocation_handle');
        if (! is_string($handle) || ! Str::isUuid($handle)) {
            $handle = (string) Str::uuid();
            $request->session()->put('revocation_handle', $handle);
        }

        return $handle;
    }

    /**
     * @return list<array{id: string, kind: string, status: string, workspaceId?: string}>
     */
    public function participationsFor(User $user): array
    {
        $user->load([
            'patient',
            'professional',
            'memberships' => fn ($query) => $query->eligible()->with('workspace.organization', 'roles'),
        ]);

        $participations = [];

        if ($user->patient !== null) {
            $participations[] = [
                'id' => $user->patient->id,
                'kind' => 'patient',
                'status' => $user->patient->status,
            ];
        }

        if ($user->professional !== null) {
            $personalWorkspace = $user->memberships->first(
                fn ($m) => $m->workspace !== null && $m->workspace->owner_user_id === $user->id,
            );
            $item = [
                'id' => $user->professional->id,
                'kind' => 'professional',
                'status' => $user->professional->publication_status,
            ];
            if ($personalWorkspace !== null) {
                $item['workspaceId'] = $personalWorkspace->workspace_id;
            }
            $participations[] = $item;
        }

        $organizations = [];
        foreach ($user->memberships as $membership) {
            if ($membership->workspace !== null && $membership->workspace->organization_id !== null && ! isset($organizations[$membership->workspace->organization_id])) {
                $organizations[$membership->workspace->organization_id] = true;
                $participations[] = [
                    'id' => $membership->workspace->organization_id,
                    'kind' => 'organization',
                    'status' => $membership->workspace->organization !== null ? $membership->workspace->organization->status : $membership->status,
                    'workspaceId' => $membership->workspace_id,
                ];
            }
        }

        return $participations;
    }

    /**
     * @return array<string, mixed>
     */
    public function build(Request $request, User $user): array
    {
        $handle = $this->ensureRevocationHandle($request);

        return [
            'sessionId' => $handle,
            'identity' => [
                'id' => (string) $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'emailVerified' => $user->hasVerifiedEmail(),
                'status' => $user->status,
            ],
            'participations' => $this->participationsFor($user),
            'memberships' => $user->memberships->map(fn ($m): array => [
                'id' => $m->id,
                'workspaceId' => $m->workspace_id,
                'workspaceName' => $m->workspace !== null ? $m->workspace->name : '',
                'organizationId' => $m->workspace?->organization_id,
                'status' => $m->status,
                'roles' => $m->roles->pluck('code')->values()->all(),
            ])->values()->all(),
            'capabilities' => $this->capabilities->forUser($user),
            'expiresAt' => SessionPolicy::expiry($request, $user)->toIso8601ZuluString(),
        ];
    }
}
