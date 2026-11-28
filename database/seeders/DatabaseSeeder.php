<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates the single admin account. Credentials come from .env
     * (ADMIN_EMAIL / ADMIN_PASSWORD). The portfolio itself starts blank.
     */
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD', 'change-me-please');

        // Never create an admin with the well-known default password on a production server.
        if (app()->isProduction() && $password === 'change-me-please') {
            throw new \RuntimeException('Set a strong ADMIN_PASSWORD in .env before seeding in production.');
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            ['name' => 'Admin', 'password' => Hash::make($password)]
        );
    }
}
