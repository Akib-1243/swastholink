<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Actions;

use App\Modules\Platform\Identity\Events\AccountCreated;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Create an account. The address stays unverified until its owner confirms it.
 */
final class CreateNewUser
{
    public function handle(string $name, string $email, string $password): User
    {
        try {
            return DB::transaction(static function () use ($name, $email, $password): User {
                $user = User::query()->create([
                    'name' => trim($name), 'email' => Str::lower(trim($email)), 'password' => Hash::make($password),
                ]);
                DB::afterCommit(static fn () => AccountCreated::dispatch($user));

                return $user;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => ['The email has already been taken.']]);
        }
    }
}
