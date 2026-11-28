<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_an_admin(): void
    {
        $this->artisan('portfolio:admin', ['--email' => 'sam@example.com', '--password' => 'a-long-password-1'])->assertSuccessful();

        $user = User::where('email', 'sam@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('a-long-password-1', $user->password));
    }

    public function test_resets_the_password_of_an_existing_admin(): void
    {
        $user = User::factory()->create(['email' => 'sam@example.com']);

        $this->artisan('portfolio:admin', ['--email' => 'sam@example.com', '--password' => 'brand-new-password-2'])->assertSuccessful();

        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('brand-new-password-2', $user->fresh()->password));
    }

    public function test_rejects_short_passwords_and_bad_emails(): void
    {
        $this->artisan('portfolio:admin', ['--email' => 'sam@example.com', '--password' => 'short'])->assertFailed();
        $this->artisan('portfolio:admin', ['--email' => 'not-an-email', '--password' => 'a-long-password-1'])->assertFailed();

        $this->assertSame(0, User::count());
    }

    public function test_generate_prints_a_working_password_once(): void
    {
        $this->artisan('portfolio:admin', ['--email' => 'sam@example.com', '--generate' => true])
            ->expectsOutputToContain('Generated password')
            ->assertSuccessful();

        $this->assertSame(1, User::count());
    }

    public function test_login_page_hints_when_no_admin_exists(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('portfolio:admin');

        User::factory()->create();

        $this->get('/admin/login')->assertOk()->assertDontSee('portfolio:admin');
    }

    public function test_no_default_credentials_ship(): void
    {
        $this->artisan('db:seed')->assertSuccessful();

        $this->assertSame(0, User::count());
    }
}
