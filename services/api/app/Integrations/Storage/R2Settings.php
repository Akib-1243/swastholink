<?php

declare(strict_types=1);

namespace App\Integrations\Storage;

use LogicException;

/** R2 S3 transport constraints, independent of the framework. */
final class R2Settings
{
    public static function validate(array $config): void
    {
        if (! preg_match('#\Ahttps://[a-f0-9]{32}(?:\.(?:eu|fedramp))?\.r2\.cloudflarestorage\.com/?\z#i', (string) ($config['endpoint'] ?? ''))
            || ! preg_match('/\A[a-z0-9][a-z0-9-]{1,61}[a-z0-9]\z/', (string) ($config['bucket'] ?? ''))
            || trim((string) ($config['key'] ?? '')) === '' || trim((string) ($config['secret'] ?? '')) === ''
            || ($config['region'] ?? null) !== 'auto') {
            throw new LogicException('Private R2 storage is not configured.');
        }
    }

    /** Create-only writes; never send unsupported ACL or object-lock headers. */
    public static function putArguments(string $bucket, string $key, string $bytes, string $mime): array
    {
        return [
            'Bucket' => $bucket,
            'Key' => $key,
            'Body' => $bytes,
            'ContentType' => $mime,
            'ContentMD5' => base64_encode(md5($bytes, true)),
            'CacheControl' => 'private, no-store',
            'IfNoneMatch' => '*',
        ];
    }
}
