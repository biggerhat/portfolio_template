<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private function project(array $attrs = []): Project
    {
        return Project::create(array_merge([
            'title' => 'Poster', 'slug' => 'poster', 'visibility' => 'public', 'layout' => 'stack',
        ], $attrs));
    }

    public function test_blank_site_pages_load(): void
    {
        foreach (['/', '/work', '/about', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_repeat_visits_increment_a_single_daily_counter(): void
    {
        $this->get('/')->assertOk();
        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        $this->assertDatabaseCount('page_views', 1);
        $this->assertDatabaseHas('page_views', ['path' => '/', 'viewed_on' => today()->toDateString(), 'count' => 3]);
    }

    public function test_public_project_is_listed_and_viewable(): void
    {
        $this->project();

        $this->get('/work')->assertSee('Poster');
        $this->get('/work/poster')->assertOk()->assertSee('Poster');
    }

    public function test_draft_is_hidden_from_guests(): void
    {
        $p = $this->project(['visibility' => 'draft']);

        $this->get('/work')->assertDontSee('Poster');
        $this->get('/work/poster')->assertNotFound();
        $this->get('/p/'.$p->share_token)->assertNotFound();
    }

    public function test_unlisted_only_reachable_by_private_link(): void
    {
        $p = $this->project(['visibility' => 'unlisted']);

        $this->get('/work')->assertDontSee('Poster');
        $this->get('/work/poster')->assertNotFound();
        $this->get('/p/'.$p->share_token)->assertOk()->assertSee('noindex', false);
    }

    public function test_password_protected_project_requires_unlock(): void
    {
        $p = $this->project(['access_password' => Hash::make('letmein1')]);

        $this->get('/work/poster')->assertOk()->assertSee('password protected');
        $this->post('/unlock/'.$p->share_token, ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->post('/unlock/'.$p->share_token, ['password' => 'letmein1'])->assertRedirect(route('projects.show', $p));
        $this->get('/work/poster')->assertDontSee('password protected');
    }

    public function test_contact_form_stores_message_and_rejects_bots(): void
    {
        $this->post('/contact', ['name' => 'Sam', 'email' => 'sam@example.com', 'message' => 'Hello'])->assertSessionHas('status');
        $this->assertSame(1, ContactMessage::count());

        $this->post('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'spam', 'website' => 'http://spam'])->assertSessionHas('status');
        $this->assertSame(1, ContactMessage::count());

        $this->post('/contact', ['name' => '', 'email' => 'nope', 'message' => ''])->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_sections_can_be_switched_off(): void
    {
        Setting::put('show_contact', '0');
        Setting::put('show_about', '0');

        $this->get('/contact')->assertNotFound();
        $this->get('/about')->assertNotFound();
        $this->post('/contact', ['name' => 'a', 'email' => 'a@b.co', 'message' => 'x'])->assertNotFound();
    }
}
