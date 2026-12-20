<?php

declare(strict_types=1);

// Isolated config contract; intentionally does not boot Laravel or touch a database.
function env(string $key, mixed $default = null): mixed
{
    return $GLOBALS['fixture'][$key] ?? $default;
}
function check(bool $ok, string $label): void
{
    if (! $ok) {
        throw new RuntimeException('FAIL: '.$label);
    }
    $GLOBALS['passed']++;
    echo 'PASS: '.$label.PHP_EOL;
}
function loadConfig(string $name, array $fixture): array
{
    $GLOBALS['fixture'] = $fixture;
    return require __DIR__.'/../../services/api/config/'.$name.'.php';
}
function rejects(string $name, array $fixture): bool
{
    try {
        loadConfig($name, $fixture);
    } catch (InvalidArgumentException) {
        return true;
    }
    return false;
}
$passed = 0;
check(loadConfig('trustedproxy', [])['proxies'] === [], 'no proxy addresses trusted by default');
check(loadConfig('trustedproxy', ['TRUSTED_PROXY_IPS' => '192.0.2.10, 2001:db8::/48,192.0.2.10'])['proxies'] === ['192.0.2.10', '2001:db8::/48'], 'explicit IPs and CIDRs parsed');
foreach (['*', '**', 'REMOTE_ADDR', '0.0.0.0/0', '::/0', '192.0.2.1/33', '2001:db8::/129', 'proxy.example', '192.0.2.1/garbage'] as $value) {
    check(rejects('trustedproxy', ['TRUSTED_PROXY_IPS' => $value]), 'reject unsafe or malformed proxy '.$value);
}
check(loadConfig('cors', ['APP_ENV' => 'production'])['allowed_origins'] === [], 'no development CORS fallback in production');
$prod = ['APP_ENV' => 'production', 'CORS_ALLOWED_ORIGINS' => 'https://swastholink.vercel.app'];
$cors = loadConfig('cors', $prod);
check($cors['allowed_origins'] === ['https://swastholink.vercel.app'], 'canonical browser origin only');
check($cors['supports_credentials'] && $cors['allowed_origins_patterns'] === [], 'credentialed exact-origin policy');
check(in_array('X-CSRF-TOKEN', $cors['allowed_headers'], true) && in_array('X-XSRF-TOKEN', $cors['allowed_headers'], true) && in_array('Authorization', $cors['allowed_headers'], true), 'standard CSRF and authorization headers retained');
foreach (['*', 'https://*.example.test', 'http://localhost:3000', 'https://example.test/', 'https://example.test/account', 'https://example.test?x=1', 'https://user:pass@example.test', 'https://example.test#x'] as $value) {
    check(rejects('cors', array_replace($prod, ['CORS_ALLOWED_ORIGINS' => $value])), 'reject invalid hosted origin '.$value);
}
check(in_array('http://localhost:3000', loadConfig('cors', ['APP_ENV' => 'local'])['allowed_origins'], true), 'local development origin retained');
check(loadConfig('mail', ['APP_ENV' => 'production', 'MAIL_MAILER' => 'array'])['delivery_enabled'] === false, 'array mailer disabled in production');
check(loadConfig('mail', ['APP_ENV' => 'testing', 'MAIL_MAILER' => 'array'])['delivery_enabled'] === true, 'array mailer allowed in testing');
check(loadConfig('mail', ['APP_ENV' => 'production', 'MAIL_MAILER' => 'resend'])['delivery_enabled'] === false, 'resend mailer fails closed without RESEND_API_KEY');
check(loadConfig('mail', ['APP_ENV' => 'production', 'MAIL_MAILER' => 'resend', 'RESEND_API_KEY' => 're_live_token'])['delivery_enabled'] === true, 'resend mailer enabled when RESEND_API_KEY is set');
check(loadConfig('mail', ['APP_ENV' => 'production', 'MAIL_MAILER' => 'smtp'])['delivery_enabled'] === false, 'production smtp fails closed on default loopback host');
check(loadConfig('mail', ['APP_ENV' => 'production', 'MAIL_MAILER' => 'smtp', 'MAIL_HOST' => 'smtp.gmail.com', 'MAIL_USERNAME' => 'ops@example.com', 'MAIL_PASSWORD' => 'app-password'])['delivery_enabled'] === true, 'production Google SMTP enabled when host and credentials are set');
check(loadConfig('mail', ['APP_ENV' => 'local', 'MAIL_MAILER' => 'smtp', 'MAIL_HOST' => '127.0.0.1'])['delivery_enabled'] === true, 'local Mailpit smtp retained without credentials');
echo "$passed checks passed\n";
