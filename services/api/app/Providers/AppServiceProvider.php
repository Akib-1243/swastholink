<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\Clinical\PatientRecords\Events\ClinicalRecordSigned;
use App\Modules\Clinical\PatientRecords\Listeners\RecordClinicalProvenance;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Listeners\SyncVerificationDecision;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Services\CredentialStatusService;
use App\Modules\Platform\Authentication\Services\DatabaseSessionHandler;
use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;
use App\Modules\Platform\Authorization\Policies\ReplayPolicy;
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
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CredentialStatusReader::class, CredentialStatusService::class);
        // `php artisan serve` hides these on Windows, and PHP then fails on every request over 16 KB.
        array_push(ServeCommand::$passthroughVariables, 'TEMP', 'TMP');
    }

    public function boot(): void
    {
        Session::extend('database', static fn ($app) => new DatabaseSessionHandler(
            DB::connection(config('session.connection')), config('session.table'), config('session.lifetime'), $app
        ));
        Gate::define('replay', [ReplayPolicy::class, 'allows']);
        Gate::policy(Membership::class, MembershipPolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(VerificationRequest::class, VerificationPolicy::class);

        Event::listen(VerificationDecided::class, SyncVerificationDecision::class);
        Event::listen(ClinicalRecordSigned::class, RecordClinicalProvenance::class);
        DB::listen(static function (QueryExecuted $query): void {
            if ($query->time >= 250) {
                Log::warning('database.slow_query', ['duration_ms' => (int) $query->time]);
            }
        });

        RateLimiter::for('credentials', static function (Request $request): array {
            $email = $request->input('email');
            $identity = is_string($email) ? mb_strtolower(trim($email)) : '';
            $prefix = $request->path().':';

            return [
                Limit::perMinute(20)->by($prefix.'network:'.$request->ip()),
                Limit::perMinute(5)->by($prefix.hash_hmac('sha256', $identity, (string) config('app.key'))),
            ];
        });

        RateLimiter::for('api', static function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?? $request->ip() ?? 'anonymous';

            return $request->isMethodSafe()
                ? Limit::perMinute(120)->by('read:'.$key)
                : Limit::perMinute(30)->by('write:'.$key);
        });

        // Public pages are rendered by the web server, so many visitors can share its one address.
        RateLimiter::for('discovery', static fn (Request $request): Limit => Limit::perMinute(600)->by('discovery:'.$request->ip()));

        // By credential, so one busy system does not slow another. The network limit slows down guessing.
        RateLimiter::for('exchange', static fn (Request $request): array => [
            Limit::perMinute(60)->by('exchange:'.hash('sha256', (string) $request->bearerToken())),
            Limit::perMinute(300)->by('exchange-network:'.$request->ip()),
        ]);

        ResetPassword::createUrlUsing(static function (User $notifiable, string $token): string {
            $accountUrl = rtrim((string) config('app.account_url', 'http://localhost:3001'), '/');

            return "{$accountUrl}/reset-password?token=".urlencode($token).'&email='.urlencode($notifiable->getEmailForPasswordReset());
        });
    }
}
