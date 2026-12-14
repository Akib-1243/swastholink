<?php

declare(strict_types=1);

use App\Integrations\Storage\R2Settings;

require __DIR__.'/../../services/api/app/Integrations/Storage/R2Settings.php';

$passed = 0;
function check(bool $condition, string $label): void
{
    global $passed;
    if (! $condition) {
        throw new RuntimeException('FAIL: '.$label);
    }
    $passed++;
    echo 'PASS: '.$label.PHP_EOL;
}

$config = ['endpoint' => 'https://'.str_repeat('a', 32).'.r2.cloudflarestorage.com', 'bucket' => 'swastholink-private', 'key' => 'fake', 'secret' => 'fake', 'region' => 'auto'];
foreach (['', '.eu', '.fedramp'] as $suffix) {
    R2Settings::validate(array_replace($config, ['endpoint' => 'https://'.str_repeat('a', 32).$suffix.'.r2.cloudflarestorage.com']));
    check(true, 'valid R2 endpoint '.$suffix);
}
foreach ([
    ['endpoint' => 'http://'.str_repeat('a', 32).'.r2.cloudflarestorage.com'],
    ['endpoint' => $config['endpoint'].'.example.com'],
    ['endpoint' => $config['endpoint'].'/bucket'],
    ['endpoint' => $config['endpoint'].'?x=y'],
    ['endpoint' => 'https://user:pass@'.str_repeat('a', 32).'.r2.cloudflarestorage.com'],
    ['endpoint' => 'https://example.r2.dev'],
    ['bucket' => 'Bad_bucket'], ['bucket' => 'ab'], ['key' => ''], ['secret' => ' '], ['region' => 'us-east-1'],
] as $invalid) {
    $rejected = false;
    try {
        R2Settings::validate(array_replace($config, $invalid));
    } catch (LogicException) {
        $rejected = true;
    }
    check($rejected, 'invalid '.array_key_first($invalid).' rejected');
}
$bytes = 'synthetic document';
$args = R2Settings::putArguments($config['bucket'], 'versions/synthetic', $bytes, 'application/pdf');
check($args['IfNoneMatch'] === '*', 'create-only conditional write');
check($args['CacheControl'] === 'private, no-store', 'private cache metadata');
check($args['ContentMD5'] === base64_encode(md5($bytes, true)), 'transfer digest');
check($args['Body'] === $bytes && $args['ContentType'] === 'application/pdf', 'payload and MIME preserved');
check(array_keys($args) === ['Bucket', 'Key', 'Body', 'ContentType', 'ContentMD5', 'CacheControl', 'IfNoneMatch'], 'no unsupported ACL or lock parameters');
echo "$passed checks passed\n";
