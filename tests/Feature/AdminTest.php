<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/admin', '/admin/projects', '/admin/settings', '/admin/entries', '/admin/export', '/admin/backup', '/admin/messages'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_works_and_bad_password_fails(): void
    {
        $user = User::factory()->create(['password' => bcrypt('correct-horse-1')]);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-1'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_dashboard_and_settings_load_for_admin(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin')->assertOk();
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/projects/create')->assertOk();
    }

    public function test_creating_a_project_optimizes_images(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/projects', [
            'title' => 'My Poster', 'layout' => 'stack', 'visibility' => 'public',
            'gallery' => [UploadedFile::fake()->image('a.jpg', 3000, 2000)],
        ])->assertRedirect();

        $project = Project::with('images')->firstOrFail();
        $image = $project->images->first();

        $this->assertStringEndsWith('.webp', $image->path);
        $this->assertStringEndsWith('_thumb.webp', $image->thumb_path);
        Storage::disk('public')->assertExists([$image->path, $image->thumb_path]);

        [$w] = getimagesizefromstring(Storage::disk('public')->get($image->path));
        $this->assertLessThanOrEqual(2400, $w);
    }

    public function test_svg_and_non_images_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/projects', [
            'title' => 'Bad', 'layout' => 'stack', 'visibility' => 'public',
            'gallery' => [UploadedFile::fake()->createWithContent('x.svg', '<svg onload="alert(1)"></svg>')],
        ])->assertSessionHasErrors('gallery.0');

        $this->assertSame(0, Project::count());
    }

    public function test_settings_reject_invalid_colors_and_fonts(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/admin/settings', [
            'site_name' => 'X', 'accent_color' => 'red; background:url(x)', 'bg_color' => '#ffffff', 'text_color' => '#111111',
            'heading_font' => "Evil'; }", 'body_font' => 'Inter', 'grid_columns' => 3, 'card_style' => 'square',
            'nav_work_label' => 'Work', 'nav_about_label' => 'About', 'nav_contact_label' => 'Contact',
            'label_brief' => 'a', 'label_process' => 'b', 'label_outcome' => 'c', 'label_skills' => 'd',
        ])->assertSessionHasErrors(['accent_color', 'heading_font']);
    }

    public function test_preset_applies_wording(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/settings/preset', ['preset' => 'photography'])->assertRedirect();
        $this->assertSame('Galleries', Setting::get('nav_work_label'));
    }

    public function test_uploaded_images_use_relative_urls_and_absolute_og_image(): void
    {
        $this->assertSame('/storage', config('filesystems.disks.public.url'));

        $project = Project::create(['title' => 'P', 'slug' => 'p', 'visibility' => 'public', 'layout' => 'stack', 'cover_image' => 'projects/x.webp']);

        $this->assertSame('/storage/projects/x.webp', parse_url($project->cover_url, PHP_URL_PATH));
        $this->get('/work/p')->assertOk()->assertSee('content="http://localhost/storage/projects/x.webp"', false);
    }
}
