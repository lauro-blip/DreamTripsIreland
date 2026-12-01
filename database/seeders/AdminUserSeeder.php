<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;

/** Creates the first admin from ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD. Never hard-codes credentials. */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_SEED_EMAIL');
        $password = env('ADMIN_SEED_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD not set — no admin user created.');

            return;
        }
        if (strlen($password) < 12) {
            $this->command?->error('ADMIN_SEED_PASSWORD must be at least 12 characters — no admin user created.');

            return;
        }

        AdminUser::query()->firstOrCreate(['email' => strtolower($email)], ['name' => 'Administrator', 'password' => $password]);
        $this->command?->info("Admin user ready: {$email}");
    }
}
