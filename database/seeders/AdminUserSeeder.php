<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the THSIN super admin and ghost dev admin from server
 * environment variables only. Passwords are never stored in code.
 *
 * Set THSIN_SUPERADMIN_PASSWORD and/or THSIN_DEVADMIN_PASSWORD in the
 * server .env, run this seeder, then remove the values from .env.
 * Re-running with a password set rotates that account's password to the
 * env value; with the env value empty/absent the account is untouched.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin(
            email: 'superadmin@tfhsin.org',
            name: 'THSIN Super Admin',
            password: env('THSIN_SUPERADMIN_PASSWORD'),
            ghost: false,
        );

        $this->seedAdmin(
            email: 'devadmin@tfhsin.org',
            name: 'Dev Admin',
            password: env('THSIN_DEVADMIN_PASSWORD'),
            ghost: true,
        );
    }

    private function seedAdmin(string $email, string $name, mixed $password, bool $ghost): void
    {
        if (! is_string($password) || $password === '') {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_super_admin' => true,
                'is_ghost' => $ghost,
            ]
        );
    }
}
