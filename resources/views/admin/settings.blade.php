@extends('layouts.admin')
@section('title', 'Site settings')
@section('content')
@php
    $file = function ($key, $label, $hint = null, $accept = 'image/*') use ($s) {
        $out = '<div class="field"><label>'.e($label).($hint ? ' <small>'.e($hint).'</small>' : '').'<input type="file" name="'.$key.'" accept="'.$accept.'"></label>';
        if ($s[$key]) {
            $out .= '<div class="current">'.(str_starts_with($accept, 'image') ? '<img src="'.e(Storage::disk('public')->url($s[$key])).'" alt="">' : '<a href="'.e(Storage::disk('public')->url($s[$key])).'" target="_blank">Current file</a>')
                .'<label class="check" style="margin:0"><input type="checkbox" name="remove_'.$key.'" value="1"> Remove</label></div>';
        }
        return new Illuminate\Support\HtmlString($out.'</div>');
    };
    $v = fn ($k) => old($k, $s[$k]);
@endphp
<h1>Site settings</h1>
<form class="panel" method="post" action="{{ route('admin.settings.preset') }}" onsubmit="return confirm('This replaces your wording, skills list, fonts and layout choices with the preset. Projects and images are not touched. Continue?')">
    @csrf
    <h2>Quick start preset</h2>
    <p class="hint">Using this site for something other than graphic design? Pick a field to set sensible wording, fonts and layout. You can tweak everything afterwards.</p>
    <div class="copy">
        <select name="preset">@foreach ($presets as $k => $pr)<option value="{{ $k }}">{{ $pr['name'] }}</option>@endforeach</select>
        <button class="btn light">Apply preset</button>
    </div>
</form>
<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="panel">
        <h2>Identity</h2>
        <div class="grid2">
            <label>Your name / brand <input name="site_name" value="{{ $v('site_name') }}" required></label>
            <label>Tagline <input name="tagline" value="{{ $v('tagline') }}"></label>
        </div>
        <label>Search description <small>Shown in Google results</small><input name="meta_description" value="{{ $v('meta_description') }}"></label>
        {{ $file('logo', 'Logo', 'Optional, shown beside your name') }}
        {{ $file('share_image', 'Link preview image', 'Shown when your link is shared in email, Instagram, iMessage… (1200×630 works best)') }}
    </div>

    <div class="panel">
        <h2>Home page</h2>
        <label>Heading <input name="hero_heading" value="{{ $v('hero_heading') }}"></label>
        <label>Subheading <textarea name="hero_subheading" rows="2">{{ $v('hero_subheading') }}</textarea></label>
        <label>Featured section title <input name="featured_heading" value="{{ $v('featured_heading') }}"></label>
        {{ $file('hero_image', 'Hero image', 'Optional portrait/artwork beside the heading') }}
        <label class="check"><input type="checkbox" name="show_hero_image" value="1" @checked($v('show_hero_image') === '1')> Show hero image</label>
    </div>

    <div class="panel">
        <h2>About page</h2>
        <label>Title <input name="about_title" value="{{ $v('about_title') }}"></label>
        <label>Bio <small>Blank line = new paragraph</small><textarea name="about_body" rows="8">{{ $v('about_body') }}</textarea></label>
        <label>Skills <small>One per line</small><textarea name="skills" rows="4">{{ $v('skills') }}</textarea></label>
        {{ $file('about_image', 'Photo') }}
        {{ $file('resume_file', 'Résumé (PDF)', null, 'application/pdf') }}
    </div>

    <div class="panel">
        <h2>Contact &amp; social</h2>
        <label>Intro text <textarea name="contact_intro" rows="2">{{ $v('contact_intro') }}</textarea></label>
        <label>Public email <small>Optional, shown on the contact page</small><input type="email" name="contact_email" value="{{ $v('contact_email') }}"></label>
        <div class="grid2">
            <label>Instagram URL <input type="url" name="instagram" value="{{ $v('instagram') }}"></label>
            <label>Behance URL <input type="url" name="behance" value="{{ $v('behance') }}"></label>
            <label>Dribbble URL <input type="url" name="dribbble" value="{{ $v('dribbble') }}"></label>
            <label>LinkedIn URL <input type="url" name="linkedin" value="{{ $v('linkedin') }}"></label>
        </div>
        <label>Footer text <small>Default: © year + name</small><input name="footer_text" value="{{ $v('footer_text') }}"></label>
    </div>

    <div class="panel">
        <h2>Wording</h2>
        <p class="hint">Rename things so the site fits your field (e.g. “Galleries”, “Projects”, “Writing”).</p>
        <div class="grid3">
            <label>Menu: work <input name="nav_work_label" value="{{ $v('nav_work_label') }}" required></label>
            <label>Menu: about <input name="nav_about_label" value="{{ $v('nav_about_label') }}" required></label>
            <label>Menu: contact <input name="nav_contact_label" value="{{ $v('nav_contact_label') }}" required></label>
        </div>
        <div class="grid2">
            <label>Project section 1 <small>default “The brief”</small><input name="label_brief" value="{{ $v('label_brief') }}" required></label>
            <label>Project section 2 <small>default “Process”</small><input name="label_process" value="{{ $v('label_process') }}" required></label>
            <label>Project section 3 <small>default “The outcome”</small><input name="label_outcome" value="{{ $v('label_outcome') }}" required></label>
            <label>Skills heading <small>e.g. Stack, Specialties, Software</small><input name="label_skills" value="{{ $v('label_skills') }}" required></label>
        </div>
    </div>

    <div class="panel">
        <h2>Sections to show</h2>
        @foreach (\App\Models\Setting::SWITCHES as $key => $label)
            <label class="check"><input type="checkbox" name="{{ $key }}" value="1" @checked($v($key) === '1')> {{ $label }}</label>
        @endforeach
    </div>

    <div class="panel">
        <h2>Look &amp; feel</h2>
        <div class="grid3">
            <label>Accent color <input type="color" name="accent_color" value="{{ $v('accent_color') }}"></label>
            <label>Background <input type="color" name="bg_color" value="{{ $v('bg_color') }}"></label>
            <label>Text color <input type="color" name="text_color" value="{{ $v('text_color') }}"></label>
        </div>
        <label class="check"><input type="checkbox" name="dark_mode" value="1" @checked($v('dark_mode') === '1')> Dark theme (overrides background &amp; text colors)</label>
        <div class="grid2">
            <label>Heading font <select name="heading_font">@foreach ($fonts as $f)<option @selected($v('heading_font') === $f)>{{ $f }}</option>@endforeach</select></label>
            <label>Body font <select name="body_font">@foreach ($fonts as $f)<option @selected($v('body_font') === $f)>{{ $f }}</option>@endforeach</select></label>
            <label>Grid columns <select name="grid_columns">@foreach ([2,3,4] as $n)<option value="{{ $n }}" @selected((int) $v('grid_columns') === $n)>{{ $n }}</option>@endforeach</select></label>
            <label>Card style <select name="card_style">
                @foreach (['square' => 'Square', 'rounded' => 'Rounded', 'tall' => 'Tall (3:4)'] as $k => $l)<option value="{{ $k }}" @selected($v('card_style') === $k)>{{ $l }}</option>@endforeach
            </select></label>
        </div>
    </div>

    <button class="btn">Save settings</button>
</form>
@endsection
