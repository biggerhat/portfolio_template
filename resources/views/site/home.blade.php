@extends('layouts.site')
@section('title', '')
@section('content')
@php $heroImg = $site['hero_image'] && $site['show_hero_image'] === '1' ? Storage::disk('public')->url($site['hero_image']) : null; @endphp
<div class="wrap">
    <section class="hero {{ $heroImg ? 'has-image' : '' }}">
        <div>
            <h1>{{ $site['hero_heading'] }}</h1>
            <p class="lead">{{ $site['hero_subheading'] }}</p>
            <a class="btn" href="{{ route('projects.index') }}">View {{ strtolower($site['nav_work_label']) }}</a>
            @if ($site['show_contact'] === '1')<a class="btn ghost" href="{{ route('contact') }}">Get in touch</a>@endif
        </div>
        @if ($heroImg)<img class="hero-image" src="{{ $heroImg }}" alt="">@endif
    </section>

    <section class="section">
        <div class="section-head">
            <h2>{{ $site['featured_heading'] }}</h2>
            <a href="{{ route('projects.index') }}">All {{ strtolower($site['nav_work_label']) }} →</a>
        </div>
        @if ($featured->isEmpty())
            <div class="empty">
                <p>Nothing here yet.</p>
                @auth<a class="btn" href="{{ route('admin.projects.create') }}">Add your first project</a>@endauth
            </div>
        @else
            @include('site._grid', ['projects' => $featured])
        @endif
    </section>
</div>
@endsection
