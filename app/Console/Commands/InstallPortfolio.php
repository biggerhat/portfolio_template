<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class InstallPortfolio extends Command
{
    protected $signature = 'portfolio:install
        {--name= : Name shown on the site}
        {--email= : Admin login email}
        {--password= : Admin password (min 10 chars). Prompted if omitted}
        {--preset= : Starter preset key (see config/presets.php)}';

    protected $description = 'Set up a fresh portfolio: database, storage link, admin account and starter preset';

    public function handle(): int
    {
        $presets = config('presets');

        $name = $this->option('name') ?: $this->ask('Name for the site (you or your brand)', 'Your Name');
        $email = $this->option('email') ?: $this->ask('Admin email');
        $password = $this->option('password') ?: $this->secret('Admin password (min 10 characters)');
        if (! $this->option('preset')) {
            foreach ($presets as $k => $p) {
                $this->line("  <info>{$k}</info>: {$p['name']}");
            }
        }
        $key = $this->option('preset') ?: $this->choice('Starter preset', array_keys($presets), 'general');

        if (! isset($presets[$key])) {
            $this->error('Unknown preset. Available: '.implode(', ', array_keys($presets)));

            return self::FAILURE;
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 10) {
            $this->error('Enter a valid email and a password of at least 10 characters.');

            return self::FAILURE;
        }

        if (! file_exists(base_path('.env'))) {
            File::copy(base_path('.env.example'), base_path('.env'));
            Artisan::call('key:generate', ['--force' => true]);
        }

        $db = config('database.connections.sqlite.database');
        if (config('database.default') === 'sqlite' && $db && ! file_exists($db)) {
            touch($db);
        }

        $this->info('Running migrations…');
        Artisan::call('migrate', ['--force' => true]);

        if (! file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => Hash::make($password)]);

        foreach ($presets[$key]['settings'] as $k => $v) {
            Setting::put($k, $v);
        }
        Setting::put('site_name', $name);
        Setting::put('hero_heading', "Hi, I'm {$name}.");

        $this->info('Done! Log in at '.rtrim(config('app.url'), '/')."/admin/login as {$email}.");
        $this->line('Next: npm install && npm run build (if you haven\'t), then php artisan serve.');

        return self::SUCCESS;
    }
}
