<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_install_creates_admin_and_applies_preset(): void
    {
        $this->artisan('portfolio:install', [
            '--name' => 'Sam Rivera', '--email' => 'sam@example.com', '--generate' => true, '--preset' => 'photography',
        ])->expectsOutputToContain('Done!')->assertSuccessful();

        $this->assertSame(1, User::count());
        $this->assertSame('Sam Rivera', Setting::get('site_name'));
        $this->assertSame('Galleries', Setting::get('nav_work_label'));
    }

    public function test_install_rejects_unknown_preset(): void
    {
        $this->artisan('portfolio:install', ['--name' => 'X', '--email' => 'a@b.co', '--generate' => true, '--preset' => 'nope'])->assertFailed();

        $this->assertSame(0, User::count());
    }
}
