<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    private const FILE_KEYS = ['logo', 'hero_image', 'about_image', 'share_image', 'resume_file'];

    public function __construct(private ImageProcessor $images) {}

    public function edit()
    {
        return view('admin.settings', ['s' => Setting::all_(), 'fonts' => Setting::FONTS, 'presets' => config('presets')]);
    }

    public function update(Request $request)
    {
        $color = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'hero_heading' => ['nullable', 'string', 'max:200'],
            'hero_subheading' => ['nullable', 'string', 'max:400'],
            'featured_heading' => ['nullable', 'string', 'max:100'],
            'about_title' => ['nullable', 'string', 'max:100'],
            'about_body' => ['nullable', 'string', 'max:20000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'contact_intro' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'behance' => ['nullable', 'url', 'max:255'],
            'dribbble' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'accent_color' => $color,
            'bg_color' => $color,
            'text_color' => $color,
            'heading_font' => ['required', 'in:'.implode(',', Setting::FONTS)],
            'body_font' => ['required', 'in:'.implode(',', Setting::FONTS)],
            'grid_columns' => ['required', 'in:2,3,4'],
            'card_style' => ['required', 'in:square,rounded,tall'],
            'nav_work_label' => ['required', 'string', 'max:40'],
            'nav_about_label' => ['required', 'string', 'max:40'],
            'nav_contact_label' => ['required', 'string', 'max:40'],
            'label_brief' => ['required', 'string', 'max:60'],
            'label_process' => ['required', 'string', 'max:60'],
            'label_outcome' => ['required', 'string', 'max:60'],
            'label_skills' => ['required', 'string', 'max:60'],
            'footer_text' => ['nullable', 'string', 'max:200'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'share_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'resume_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        foreach (self::FILE_KEYS as $key) {
            unset($data[$key]);

            if ($request->hasFile($key)) {
                $this->deleteFile(Setting::get($key));
                Setting::put($key, $key === 'resume_file'
                    ? $request->file($key)->store('site', 'public')
                    : $this->images->store($request->file($key), 'site')['path']);
            } elseif ($request->boolean("remove_$key")) {
                $this->deleteFile(Setting::get($key));
                Setting::put($key, null);
            }
        }

        $data['show_hero_image'] = $request->boolean('show_hero_image') ? '1' : '0';
        $data['dark_mode'] = $request->boolean('dark_mode') ? '1' : '0';
        foreach (array_keys(Setting::SWITCHES) as $switch) {
            $data[$switch] = $request->boolean($switch) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('status', 'Settings saved.');
    }

    /** Apply a starter preset (wording, starter text, look). Never touches projects or uploaded images. */
    public function preset(Request $request)
    {
        $presets = config('presets');
        $key = $request->validate(['preset' => ['required', 'in:'.implode(',', array_keys($presets))]])['preset'];

        foreach ($presets[$key]['settings'] as $k => $v) {
            Setting::put($k, $v);
        }

        return back()->with('status', "Applied the “{$presets[$key]['name']}” preset. Review the settings below.");
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
