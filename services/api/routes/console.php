<?php

use App\Integrations\AI\SyntheticEvaluation;
use App\Modules\Platform\Audit\Services\AuditRetentionService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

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

Artisan::command('audit:review {demoEnd}', function (): void {
    $end = Carbon::createFromFormat('!Y-m-d', $this->argument('demoEnd'), 'UTC');
    $this->line(json_encode(app(AuditRetentionService::class)->review($end), JSON_THROW_ON_ERROR));
})->purpose('Report held synthetic audit evidence without removing records');
