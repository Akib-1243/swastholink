<?php

use App\Integrations\AI\SyntheticEvaluation;
use App\Integrations\Storage\R2Settings;
use App\Modules\Interoperability\DataExchange\Jobs\PurgeExchangePayloads;
use App\Modules\Interoperability\IntegrationGateway\Jobs\PurgeInboundMessagePayloads;
use App\Modules\Platform\Audit\Exceptions\AuditIntegrityException;
use App\Modules\Platform\Audit\Jobs\ArchiveAuditLogs;
use App\Modules\Platform\Audit\Jobs\VerifyAuditIntegrity;
use App\Modules\Platform\Audit\Services\AuditRetentionService;
use App\Modules\Platform\Authentication\Jobs\ExpireAccountRecoveryRequests;
use App\Modules\Platform\Authorization\Jobs\ExpireTemporaryAccessGrants;
use App\Modules\Platform\Authorization\Services\PermissionService;
use App\Modules\Platform\Authorization\Services\RoleService;
use App\Modules\Platform\Memberships\Jobs\ExpireOrganizationInvitations;
use App\Modules\Privacy\ConsentManagement\Jobs\ExpireConsentGrants;
use App\Modules\SharedServices\Webhooks\Services\WebhookDispatcher;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ai:evaluate', function (SyntheticEvaluation $evaluation): int {
    if (! app()->environment('local', 'testing')) {
        $this->error('Evaluation is restricted to isolated local/testing environments.');

        return 1;
    }

    $passed = $evaluation->run();
    $this->line($passed ? 'Synthetic evaluation passed.' : 'Synthetic evaluation unavailable.');

    return $passed ? 0 : 1;
})->purpose('Check the private synthetic AI adapter and source validation');

Artisan::command('admin:bootstrap {email : Verified account that becomes the first administrator}', function (RoleService $roles): int {
    try {
        $user = $roles->bootstrapAdministrator((string) $this->argument('email'));
    } catch (HttpExceptionInterface $exception) {
        $this->error($exception->getMessage());

        return 1;
    }
    $this->info("Account {$user->id} is now the platform administrator.");

    return 0;
})->purpose('Grant the first platform administrator; refuses once one exists');

Artisan::command('authorization:permission {change : grant or revoke} {role} {capability}', function (PermissionService $permissions): int {
    if (! in_array($this->argument('change'), ['grant', 'revoke'], true)) {
        $this->error('Choose grant or revoke.');

        return 1;
    }
    try {
        $permissions->change((string) $this->argument('role'), (string) $this->argument('capability'), $this->argument('change') === 'grant');
    } catch (HttpExceptionInterface|ModelNotFoundException $exception) {
        $this->error($exception instanceof ModelNotFoundException ? 'Unknown role or permission.' : $exception->getMessage());

        return 1;
    }
    $this->info('Role permissions updated. RoleSeeder holds the defaults: update it too, or the next seeding undoes this.');

    return 0;
})->purpose('Change what a role may do; needs the migration database account');

Artisan::command('platform:maintain', function (): int {
    foreach ([ExpireOrganizationInvitations::class, ExpireAccountRecoveryRequests::class, ExpireTemporaryAccessGrants::class, ExpireConsentGrants::class, PurgeExchangePayloads::class, PurgeInboundMessagePayloads::class, ArchiveAuditLogs::class] as $job) {
        dispatch_sync(new $job);
    }
    // Idempotency reservations expire after a day; nothing else removes the rows.
    DB::table('idempotency_keys')->where('expires_at', '<=', now())->delete();
    try {
        dispatch_sync(new VerifyAuditIntegrity);
    } catch (AuditIntegrityException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }
    $this->info('Expired access closed; audit history sealed and verified.');

    return 0;
})->purpose('Daily upkeep: close expired access, then seal and verify the audit history');

Schedule::command('platform:maintain')->dailyAt('00:10')->withoutOverlapping();
Schedule::command('outbox:dispatch')->everyMinute()->withoutOverlapping();

Artisan::command('outbox:dispatch {--limit=50}', function (): int {
    $summary = app(WebhookDispatcher::class)->dispatchDue((int) $this->option('limit'));
    $this->line(json_encode($summary, JSON_THROW_ON_ERROR));

    return 0;
})->purpose('Deliver due outbox events to active webhook subscriptions');

Artisan::command('audit:review {demoEnd}', function (): void {
    $end = Carbon::createFromFormat('!Y-m-d', $this->argument('demoEnd'), 'UTC');
    $this->line(json_encode(app(AuditRetentionService::class)->review($end), JSON_THROW_ON_ERROR));
})->purpose('Report held synthetic audit evidence without removing records');

Artisan::command('storage:r2-check {--confirm-synthetic : Confirm this is an isolated synthetic-data bucket}', function (): int {
    if (! $this->option('confirm-synthetic')) {
        $this->error('Use an isolated synthetic bucket and --confirm-synthetic.');

        return 1;
    }

    $key = 'smoke/'.Str::uuid().'.txt';
    $bytes = 'SwasthoLink synthetic R2 transport check';
    $created = false;
    $passed = false;
    try {
        $config = config('filesystems.disks.r2', []);
        R2Settings::validate($config);
        $disk = Storage::disk('r2');
        if (! $disk instanceof AwsS3V3Adapter) {
            throw new LogicException('Invalid R2 adapter.');
        }
        $client = $disk->getClient();
        $client->putObject(R2Settings::putArguments($config['bucket'], $key, $bytes, 'text/plain'));
        $created = true;
        $stream = $disk->readStream($key);
        if (! is_resource($stream)) {
            throw new RuntimeException('Read failed.');
        }
        try {
            $passed = stream_get_contents($stream, strlen($bytes) + 1) === $bytes;
        } finally {
            fclose($stream);
        }
    } catch (Throwable) {
        $passed = false;
    } finally {
        // Never delete an object after an uncertain create or failed precondition.
        if ($created) {
            try {
                $client->deleteObject(['Bucket' => $config['bucket'], 'Key' => $key]);
                $passed = $passed && ! $client->doesObjectExistV2($config['bucket'], $key);
            } catch (Throwable) {
                $passed = false;
            }
        }
    }

    if (! $passed) {
        $this->error('R2 check failed. Inspect the isolated bucket for synthetic key '.$key.'; no credentials were printed.');

        return 1;
    }
    $this->info('R2 synthetic write, read, integrity and delete checks passed.');

    return 0;
})->purpose('Verify private R2 S3 transport without clinical data');
