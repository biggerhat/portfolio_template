@extends('layouts.site')
@section('title', $site['nav_about_label'].' —')
@section('content')
@php $labels = \App\Models\Entry::SECTIONS; @endphp
<div class="wrap two-col">
    <div>
        @if ($site['about_image'])<img class="portrait" src="{{ Storage::disk('public')->url($site['about_image']) }}" alt="{{ $site['site_name'] }}">@endif
    </div>
    <div>
        <h1>{{ $site['about_title'] }}</h1>
        <p class="muted">{{ $site['tagline'] }}</p>
        <div class="prose">
            @foreach (preg_split('/\R{2,}/', trim((string) $site['about_body'])) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach
        </div>
        @if ($site['show_skills'] === '1' && trim((string) $site['skills']))
            <h2>{{ $site['label_skills'] }}</h2>
            <ul class="skills">
                @foreach (preg_split('/\R/', trim($site['skills'])) as $skill)@if (trim($skill))<li>{{ trim($skill) }}</li>@endif @endforeach
            </ul>
        @endif

        @foreach (['education', 'experience', 'award'] as $sec)
            @if ($site['show_'.$sec] === '1' && ($entries[$sec] ?? collect())->isNotEmpty())
                <h2>{{ $labels[$sec] }}</h2>
                <ul class="timeline">
                    @foreach ($entries[$sec] as $e)
                        <li>
                            <div class="when">{{ $e->period }}</div>
                            <div><b>{{ $e->title }}</b>@if ($e->subtitle)<br><span class="muted">{{ $e->subtitle }}</span>@endif
                                @if ($e->body)<p>{{ $e->body }}</p>@endif</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endforeach

        @if ($site['show_quote'] === '1' && ($entries['quote'] ?? collect())->isNotEmpty())
            <h2>{{ $labels['quote'] }}</h2>
            @foreach ($entries['quote'] as $q)
                <blockquote class="quote">“{{ $q->body ?: $q->title }}”<footer>{{ $q->body ? $q->title : '' }}@if ($q->subtitle) · {{ $q->subtitle }}@endif</footer></blockquote>
            @endforeach
        @endif

        <p>
            @if ($site['resume_file'])<a class="btn" href="{{ Storage::disk('public')->url($site['resume_file']) }}" target="_blank">Download résumé</a>@endif
            @if ($site['show_contact'] === '1')<a class="btn ghost" href="{{ route('contact') }}">Contact me</a>@endif
        </p>
    </div>
</div>
@endsection
