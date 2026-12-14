<?php

// No automatic or wildcard trust. Populate only with verified ingress addresses/ranges.
$proxies = array_values(array_unique(array_filter(array_map(
    'trim', explode(',', (string) env('TRUSTED_PROXY_IPS', '')),
), static fn (string $value): bool => $value !== '')));

foreach ($proxies as $proxy) {
    $parts = explode('/', $proxy);
    $ip = $parts[0];
    if (count($parts) > 2 || filter_var($ip, FILTER_VALIDATE_IP) === false) {
        throw new InvalidArgumentException('TRUSTED_PROXY_IPS must contain explicit IP addresses or CIDRs.');
    }
    if (isset($parts[1])) {
        $max = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false ? 32 : 128;
        if (! ctype_digit($parts[1]) || (int) $parts[1] < 1 || (int) $parts[1] > $max) {
            throw new InvalidArgumentException('TRUSTED_PROXY_IPS contains an invalid or unrestricted CIDR.');
        }
    }
}

return ['proxies' => $proxies];
