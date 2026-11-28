<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'portfolio:admin
        {--email= : Admin login email}
        {--name=Admin : Display name}
        {--password= : Password (min 10 chars). Prompted if omitted. Prefer the prompt: arguments land in shell history}
        {--generate : Generate a random password and print it once}';

    protected $description = 'Create an admin account, or reset the password of an existing one';

    public function handle(): int
    {
        $email = $this->option('email') ?: $this->ask('Admin email');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        $generated = false;
        $password = $this->option('password');

        if ($this->option('generate')) {
            $password = Str::password(20, symbols: false);
            $generated = true;
        } elseif (! $password) {
            $password = $this->secret('Password (min 10 characters)');

            if ($password !== $this->secret('Confirm password')) {
                $this->error('Passwords do not match.');

                return self::FAILURE;
            }
        }

        if (strlen((string) $password) < 10) {
            $this->error('The password must be at least 10 characters.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $existed = $user->exists;
        $user->name = $existed ? $user->name : $this->option('name');
        $user->password = Hash::make($password);
        $user->save();

        $this->info($existed ? "Password updated for {$email}." : "Admin created: {$email}.");

        if ($generated) {
            $this->warn("Generated password (shown once): {$password}");
        }

        $this->line('Log in at /admin/login on your site (http://localhost:8000/admin/login if you use `php artisan serve`).');

        return self::SUCCESS;
    }
}
