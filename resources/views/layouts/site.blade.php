@php
    use Illuminate\Support\Facades\Storage;
    $dark = $site['dark_mode'] === '1';
    $bg = $dark ? '#0f0f10' : $site['bg_color'];
    $text = $dark ? '#f2f2f2' : $site['text_color'];
    $radius = $site['card_style'] === 'rounded' ? '22px' : '2px';
    $ratio = $site['card_style'] === 'tall' ? '3 / 4' : '1 / 1';
    $fontQuery = collect([$site['heading_font'], $site['body_font']])->unique()
        ->map(fn ($f) => str_replace(' ', '-', strtolower($f)).':400,600,700')->implode('|');
    $url = fn ($k) => $site[$k] ? Storage::disk('public')->url($site[$k]) : null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') {{ $site['site_name'] }}</title>
    @php $desc = trim($__env->yieldContent('og_description')) ?: $site['meta_description']; @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['site_name'] }}">
    <meta property="og:title" content="@yield('og_title', $site['site_name'])">
    <meta property="og:description" content="{{ $desc }}">
    @php $ogImage = trim($__env->yieldContent('og_image')) ?: ($url('share_image') ?: ($url('hero_image') ?: $url('about_image'))); @endphp
    @php $ogImage = $ogImage ? (str_starts_with($ogImage, '/') ? url($ogImage) : $ogImage) : null; @endphp
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}"><meta name="twitter:card" content="summary_large_image">@endif
    @yield('head')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ $fontQuery }}&display=swap" rel="stylesheet">
    @vite('resources/css/site.css')
    <style>
        :root {
            --bg: {{ $bg }}; --text: {{ $text }}; --accent: {{ $site['accent_color'] }};
            --heading-font: '{{ $site['heading_font'] }}'; --body-font: '{{ $site['body_font'] }}';
            --cols: {{ (int) $site['grid_columns'] }}; --radius: {{ $radius }}; --ratio: {{ $ratio }};
        }
    </style>
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a href="{{ route('home') }}" class="brand">
            @if ($url('logo'))<img src="{{ $url('logo') }}" alt="">@endif
            {{ $site['site_name'] }}
        </a>
        <nav class="nav">
            <a href="{{ route('projects.index') }}" @class(['active' => request()->routeIs('projects.*')])>{{ $site['nav_work_label'] }}</a>
            @if ($site['show_about'] === '1')<a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>{{ $site['nav_about_label'] }}</a>@endif
            @if ($site['show_contact'] === '1')<a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>{{ $site['nav_contact_label'] }}</a>@endif
        </nav>
    </div>
</header>

<main>@yield('content')</main>

<footer class="site-footer">
    <div class="wrap">
        <span class="muted">{{ $site['footer_text'] ?: '© '.date('Y').' '.$site['site_name'] }}</span>
        <div class="social">
            @foreach (['instagram' => 'Instagram', 'behance' => 'Behance', 'dribbble' => 'Dribbble', 'linkedin' => 'LinkedIn'] as $key => $label)
                @if ($site[$key])<a href="{{ $site[$key] }}" target="_blank" rel="noopener">{{ $label }}</a>@endif
            @endforeach
        </div>
    </div>
</footer>
</body>
</html>
