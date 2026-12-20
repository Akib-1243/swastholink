<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use InvalidArgumentException;

/**
 * Time-based one-time codes for authenticator apps (RFC 6238, SHA-1, 6 digits, 30-second step) — gap G-22.
 *
 * Kept here because the API has no TOTP dependency; it is small enough to hold all of it.
 */
final class TotpService
{
    public const int PERIOD = 30;

    public const int DIGITS = 6;

    private const string ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /** A new 160-bit secret, written the way authenticator apps expect it (base32, 32 characters). */
    public function generateSecret(): string
    {
        return $this->base32Encode(random_bytes(20));
    }

    /** The URI an authenticator app reads, usually shown as a QR code. */
    public function otpauthUri(string $account, string $secret, ?string $issuer = null): string
    {
        $issuer ??= (string) config('app.name', 'SwasthoLink');

        return 'otpauth://totp/'.rawurlencode($issuer).':'.rawurlencode($account)
            .'?secret='.$secret.'&issuer='.rawurlencode($issuer)
            .'&algorithm=SHA1&digits='.self::DIGITS.'&period='.self::PERIOD;
    }

    /** The code for one step; the current step when none is given. */
    public function code(string $secret, ?int $step = null): string
    {
        $counter = $step ?? intdiv(time(), self::PERIOD);
        $binary = pack('N2', ($counter >> 32) & 0xFFFFFFFF, $counter & 0xFFFFFFFF);
        $hash = hash_hmac('sha1', $binary, $this->base32Decode($secret), true);
        $offset = ord($hash[19]) & 0x0F;
        $value = ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF);

        return str_pad((string) ($value % (10 ** self::DIGITS)), self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * The step a code belongs to, when it is valid now (one step of clock drift either way) and not used before.
     * A code from a step at or before the last used one is refused, so one code never works twice.
     */
    public function verify(string $secret, string $code, ?int $lastUsedStep): ?int
    {
        $code = trim($code);
        if (preg_match('/^\d{6}$/D', $code) !== 1) {
            return null;
        }
        $now = intdiv(time(), self::PERIOD);
        for ($step = $now - 1; $step <= $now + 1; $step++) {
            if ($lastUsedStep !== null && $step <= $lastUsedStep) {
                continue;
            }
            if (hash_equals($this->code($secret, $step), $code)) {
                return $step;
            }
        }

        return null;
    }

    private function base32Encode(string $bytes): string
    {
        $bits = '';
        foreach (str_split($bytes) as $char) {
            $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            $out .= self::ALPHABET[bindec(str_pad($chunk, 5, '0', STR_PAD_RIGHT))];
        }

        return $out;
    }

    private function base32Decode(string $secret): string
    {
        $secret = strtoupper((string) preg_replace('/[\s=]+/', '', $secret));
        $bits = '';
        foreach (str_split($secret) as $char) {
            $index = strpos(self::ALPHABET, $char);
            if ($index === false) {
                throw new InvalidArgumentException('The authenticator secret is not base32.');
            }
            $bits .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 8) as $chunk) {
            if (strlen($chunk) === 8) {
                $out .= chr(bindec($chunk));
            }
        }

        return $out;
    }
}
