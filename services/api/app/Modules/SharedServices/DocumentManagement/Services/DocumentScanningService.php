<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Services;

use App\Integrations\Storage\DocumentStorage;
use App\Modules\SharedServices\DocumentManagement\Enums\DocumentScanStatus;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use Illuminate\Process\Exceptions\ProcessTimedOutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;
use RuntimeException;

final class DocumentScanningService
{
    public function __construct(private DocumentStorage $storage) {}

    public function scan(Document $document): DocumentScanStatus
    {
        $status = DocumentScanStatus::from($document->scan_status);
        $executable = config('filesystems.document_scanner');
        if (! is_string($executable) || $executable === '' || in_array($status, [DocumentScanStatus::Clean, DocumentScanStatus::Infected], true)) {
            return $status;
        }

        $lock = Cache::lock('documents:scan', 40);
        if (! $lock->get()) {
            return $status;
        }

        try {
            $document->refresh();
            $status = DocumentScanStatus::from($document->scan_status);
            if (in_array($status, [DocumentScanStatus::Clean, DocumentScanStatus::Infected], true)) {
                return $status;
            }
            try {
                $verdict = $this->inspect($executable, $this->storage->read($document->id));
            } catch (ProcessTimedOutException|RuntimeException) {
                $verdict = DocumentScanStatus::Failed;
            }
            Document::query()->whereKey($document->id)->where('version', $document->version)->update([
                'scan_status' => $verdict->value,
                'version' => $document->version + 1,
            ]);

            return DocumentScanStatus::from($document->refresh()->scan_status);
        } finally {
            $lock->release();
        }
    }

    private function inspect(string $executable, string $bytes): DocumentScanStatus
    {
        $command = [
            $executable,
            '--no-summary',
            '--fail-if-cvd-older-than=7',
            '--alert-exceeds-max=yes',
            '--alert-encrypted=yes',
            '--max-filesize=10M',
        ];
        $database = config('filesystems.document_scanner_database');
        if (is_string($database) && $database !== '') {
            $command[] = '--database='.$database;
        }
        $command[] = '-';
        $result = Process::timeout(20)->input($bytes)->quietly()->run($command);

        return match ($result->exitCode()) {
            0 => DocumentScanStatus::Clean,
            1 => DocumentScanStatus::Infected,
            default => DocumentScanStatus::Failed,
        };
    }
}
