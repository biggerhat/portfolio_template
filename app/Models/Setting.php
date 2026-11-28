<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** Default values; also defines which keys exist in the admin. */
    public const DEFAULTS = [
        // Identity
        'site_name' => 'Your Name',
        'tagline' => 'Creative Portfolio',
        'meta_description' => 'Portfolio of a graphic design student.',
        'logo' => null,
        'share_image' => null,
        // Home
        'hero_heading' => 'Hi, I\'m Your Name.',
        'hero_subheading' => 'I design brands, posters, and editorial layouts.',
        'hero_image' => null,
        'featured_heading' => 'Selected work',
        'show_hero_image' => '1',
        // About
        'about_title' => 'About me',
        'about_body' => "Write a little about yourself here: what you study, what you love making, and what you're looking for.",
        'about_image' => null,
        'skills' => "Branding\nTypography\nIllustration\nLayout",
        'resume_file' => null,
        // Contact
        'contact_intro' => 'Want to work together or just say hi? Send me a note.',
        'contact_email' => null,
        // Social
        'instagram' => null,
        'behance' => null,
        'dribbble' => null,
        'linkedin' => null,
        // Wording (so the site fits any field)
        'nav_work_label' => 'Work',
        'nav_about_label' => 'About',
        'nav_contact_label' => 'Contact',
        'label_brief' => 'The brief',
        'label_process' => 'Process',
        'label_outcome' => 'The outcome',
        'label_skills' => 'Skills',
        // Section switches ('1' = shown)
        'show_about' => '1',
        'show_contact' => '1',
        'show_filters' => '1',
        'show_skills' => '1',
        'show_story' => '1',
        'show_updated' => '1',
        'show_education' => '1',
        'show_experience' => '1',
        'show_award' => '1',
        'show_quote' => '1',
        // Look & feel
        'accent_color' => '#e4572e',
        'bg_color' => '#ffffff',
        'text_color' => '#111111',
        'heading_font' => 'Space Grotesk',
        'body_font' => 'Inter',
        'grid_columns' => '3',
        'card_style' => 'square',   // square | rounded | tall
        'dark_mode' => '0',
        'footer_text' => null,
    ];

    public const FONTS = [
        'Inter', 'Space Grotesk', 'DM Sans', 'Poppins', 'Montserrat', 'Work Sans',
        'Playfair Display', 'DM Serif Display', 'Lora', 'Fraunces', 'Bebas Neue',
        'Archivo Black', 'Syne', 'Space Mono',
    ];

    /** Switch keys editable as checkboxes in admin. */
    public const SWITCHES = [
        'show_about' => 'About page',
        'show_contact' => 'Contact page',
        'show_filters' => 'Category filter on Work page',
        'show_skills' => 'Skills list on About page',
        'show_story' => 'Project story sections (brief / process / outcome)',
        'show_updated' => '"Last updated" on project pages',
        'show_education' => 'Education list',
        'show_experience' => 'Experience list',
        'show_award' => 'Awards list',
        'show_quote' => 'Testimonials',
    ];

    public static function enabled(string $key): bool
    {
        return (self::all_()[$key] ?? '1') === '1';
    }

    public static function all_(): array
    {
        return Cache::rememberForever('settings', function () {
            return array_merge(self::DEFAULTS, static::query()->pluck('value', 'key')->all());
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all_()[$key] ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
