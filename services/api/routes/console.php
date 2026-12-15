<?php

use App\Integrations\AI\SyntheticEvaluation;
use App\Integrations\Storage\R2Settings;
use App\Modules\Platform\Audit\Services\AuditRetentionService;
use App\Modules\Platform\Authorization\Services\RoleService;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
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
