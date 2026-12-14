<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class PasswordBytes implements ValidationRule
{
    public function __construct(private bool $newPassword = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || strlen($value) > 72 || str_contains($value, "\0")) {
            $fail('Use a password of at most 72 bytes.');
        } elseif ($this->newPassword && (preg_match('/^(.)\1+$/us', $value)
            || in_array(strtolower(trim($value)), ['password123456789', '123456789012345', '1234567890123456', 'qwertyuiopasdfgh', 'passwordpassword', 'swastholink12345', 'letmeinletmeinletmein'], true))) {
            $fail('Choose a less common password.');
        }
    }
}
