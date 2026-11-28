@extends('layouts.site')
@section('title', $project->title.' —')
@section('og_title', $project->title.' — '.$site['site_name'])
@section('og_description', (string) ($project->summary ?: \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 160)))
@section('og_image', (string) $project->cover_url)
@section('head')@if ($project->visibility !== 'public' || $viaToken)<meta name="robots" content="noindex">@endif @endsection
@section('content')
@php
    $para = fn ($t) => preg_split('/\R{2,}/', trim((string) $t));
    $final = $project->final_images;
    $proc = $project->process_images;
    $story = $site['show_story'] === '1';
@endphp
<div class="wrap">
    <header class="project-head">
        @if ($project->visibility === 'draft')<p class="flash">Draft: only you can see this.</p>
        @elseif ($project->visibility === 'unlisted' && auth()->check())<p class="flash">Unlisted: only reachable by its private link.</p>@endif
        <h1>{{ $project->title }}</h1>
        @if ($project->summary)<p class="lead">{{ $project->summary }}</p>@endif
        <div class="meta">
            @foreach (['Category' => $project->category, 'Client' => $project->client, 'Year' => $project->year, 'Tools' => implode(', ', $project->tool_list)] as $label => $val)
                @if ($val)<div><span>{{ $label }}</span>{{ $val }}</div>@endif
            @endforeach
        </div>
        @if ($project->description)
            <div class="prose">@foreach ($para($project->description) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach</div>
        @endif
        @if ($project->external_url)<p><a class="btn ghost" href="{{ $project->external_url }}" target="_blank" rel="noopener">View live project ↗</a></p>@endif
    </header>

    @if ($project->cover_image)
        <div class="gallery"><figure><img src="{{ $project->cover_url }}" alt="{{ $project->title }}"></figure></div>
    @endif

    @if ($story && ($project->brief || $project->outcome))
        <div class="story">
            @if ($project->brief)<section><h2>{{ $site['label_brief'] }}</h2><div class="prose">@foreach ($para($project->brief) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach</div></section>@endif
            @if ($project->outcome)<section><h2>{{ $site['label_outcome'] }}</h2><div class="prose">@foreach ($para($project->outcome) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach</div></section>@endif
        </div>
    @endif

    @if ($final->isNotEmpty())
        <div class="gallery layout-{{ $project->layout }}">
            @foreach ($final as $img)
                <figure>
                    <img src="{{ $img->url }}" alt="{{ $img->alt ?: ($img->caption ?: $project->title) }}" loading="lazy">
                    @if ($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    @endif

    @foreach ($project->video_embeds as $embed)
        <div class="video"><iframe src="{{ $embed }}" loading="lazy" allowfullscreen title="Video for {{ $project->title }}"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
    @endforeach

    @if (($story && $project->process) || $proc->isNotEmpty())
        <section class="process">
            <h2>{{ $site['label_process'] }}</h2>
            @if ($story && $project->process)<div class="prose">@foreach ($para($project->process) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach</div>@endif
            @if ($proc->isNotEmpty())
                <div class="gallery layout-columns">
                    @foreach ($proc as $img)
                        <figure>
                            <img src="{{ $img->url }}" alt="{{ $img->alt ?: ($img->caption ?: 'Process: '.$project->title) }}" loading="lazy">
                            @if ($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif
                        </figure>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if ($site['show_updated'] === '1')<p class="muted updated">Last updated {{ $project->updated_at->format('F Y') }}</p>@endif

    @if ($next)
        <div class="next"><span class="muted">Next project</span><br><a href="{{ route('projects.show', $next) }}">{{ $next->title }} →</a></div>
    @endif
</div>

<dialog class="lightbox" id="lightbox"><img alt=""></dialog>
<script>
    const lb = document.getElementById('lightbox'), lbImg = lb.querySelector('img');
    document.querySelectorAll('.gallery img').forEach(i => i.addEventListener('click', () => { lbImg.src = i.src; lbImg.alt = i.alt; lb.showModal(); }));
    lb.addEventListener('click', () => lb.close());
</script>
@endsection
