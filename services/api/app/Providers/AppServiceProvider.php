<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Listeners\SyncVerificationDecision;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Services\CredentialStatusService;
use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Memberships\Policies\MembershipPolicy;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Organizations\Policies\OrganizationPolicy;
use App\Modules\Platform\Verification\Events\VerificationDecided;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use App\Modules\Platform\Verification\Policies\VerificationPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CredentialStatusReader::class, CredentialStatusService::class);
    }

    public function boot(): void
    {
        Gate::policy(Membership::class, MembershipPolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(VerificationRequest::class, VerificationPolicy::class);

        Event::listen(VerificationDecided::class, SyncVerificationDecision::class);

        RateLimiter::for('api', static function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?? $request->ip() ?? 'anonymous';

            return Limit::perMinute(60)->by((string) $key);
        });

        ResetPassword::createUrlUsing(static function (User $notifiable, string $token): string {
            $accountUrl = rtrim((string) config('app.account_url', 'http://localhost:3001'), '/');

            return "{$accountUrl}/reset-password?token=".urlencode($token).'&email='.urlencode($notifiable->getEmailForPasswordReset());
        });
    }
}
