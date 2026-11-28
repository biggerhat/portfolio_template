@php
    $S = \App\Models\Setting::all_();
    $labels = \App\Models\Entry::SECTIONS;
    $para = fn ($t) => preg_split('/\R{2,}/', trim((string) $t));
    $disk = Storage::disk('public');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $S['site_name'] }} — Portfolio</title>
    <meta name="robots" content="noindex">
    <link href="https://fonts.bunny.net/css?family={{ str_replace(' ', '-', strtolower($S['heading_font'])) }}:400,700|{{ str_replace(' ', '-', strtolower($S['body_font'])) }}:400,600&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: '{{ $S['body_font'] }}', sans-serif; color: #111; font-size: 11pt; line-height: 1.5; }
        h1, h2, h3 { font-family: '{{ $S['heading_font'] }}', sans-serif; margin: 0 0 .4em; line-height: 1.1; }
        h1 { font-size: 40pt; } h2 { font-size: 22pt; } h3 { font-size: 13pt; margin-top: 1em; color: {{ $S['accent_color'] }}; }
        h1, h2, h3, .meta { break-after: avoid; page-break-after: avoid; }
        p { orphans: 3; widows: 3; }
        .page { page-break-after: always; break-after: page; }
        .page:last-child { page-break-after: auto; break-after: auto; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 12mm; }
        .meta { color: #555; font-size: 10pt; margin-bottom: 4mm; }
        .imgs { display: grid; grid-template-columns: repeat(2, 1fr); gap: 5mm; margin-top: 5mm; }
        .imgs img { width: 100%; max-height: 120mm; object-fit: contain; background: #f3f3f3; break-inside: avoid; }
        .imgs.single { grid-template-columns: 1fr; }
        figure { margin: 0; break-inside: avoid; } figcaption { font-size: 9pt; color: #666; }
        .accent { color: {{ $S['accent_color'] }}; }
        ul { padding-left: 1.1em; margin: 0 0 4mm; }
        .bar { position: sticky; top: 0; background: #111; color: #fff; padding: 10px 16px; display: flex; gap: 12px; align-items: center; font-family: system-ui; }
        .bar button { padding: 6px 14px; border: 0; border-radius: 6px; font: inherit; cursor: pointer; }
        @media print { .bar { display: none; } }
        .wrap { padding: 8mm 10mm; }
        @media print { .wrap { padding: 0; } }
    </style>
</head>
<body>
<div class="bar"><button onclick="print()">Print / Save as PDF</button><span>Tip: choose “Save as PDF”, landscape, and turn on “Background graphics”.</span></div>
<div class="wrap">
@if ($cover)
<section class="page">
    <h1>{{ $S['site_name'] }}</h1>
    <p class="accent" style="font-size:16pt">{{ $S['tagline'] }}</p>
    <div class="cols">
        <div>
            @foreach ($para($S['about_body']) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach
            @if ($S['contact_email'])<p><b>{{ $S['contact_email'] }}</b></p>@endif
            @foreach (['instagram', 'behance', 'dribbble', 'linkedin'] as $k)@if ($S[$k])<div>{{ $S[$k] }}</div>@endif @endforeach
        </div>
        <div>
            @foreach (['education', 'experience', 'award'] as $sec)
                @if (($entries[$sec] ?? collect())->isNotEmpty())
                    <h3>{{ $labels[$sec] }}</h3>
                    <ul>@foreach ($entries[$sec] as $e)<li><b>{{ $e->title }}</b>@if ($e->subtitle), {{ $e->subtitle }}@endif @if ($e->period)<span class="meta">({{ $e->period }})</span>@endif</li>@endforeach</ul>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

@foreach ($projects as $p)
    @php $final = $p->final_images; $proc = $process ? $p->process_images : collect(); @endphp
    <section class="page">
        <h2>{{ $p->title }}</h2>
        <div class="meta">{{ collect([$p->category, $p->client, $p->year, implode(', ', $p->tool_list)])->filter()->implode(' · ') }}</div>
        <div class="cols">
            <div>
                @if ($p->summary)<p><b>{{ $p->summary }}</b></p>@endif
                @foreach ($para($p->description) as $t)@if ($t)<p>{!! nl2br(e($t)) !!}</p>@endif @endforeach
            </div>
            <div>
                @if ($p->brief)<h3>{{ $S['label_brief'] }}</h3>@foreach ($para($p->brief) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach @endif
                @if ($p->outcome)<h3>{{ $S['label_outcome'] }}</h3>@foreach ($para($p->outcome) as $t)<p>{!! nl2br(e($t)) !!}</p>@endforeach @endif
            </div>
        </div>
        @php $all = $final->prepend(null)->filter(); if ($p->cover_image) { $all = $all->prepend((object) ['url' => $p->cover_url, 'caption' => null, 'alt' => $p->title]); } @endphp
        <div class="imgs {{ $all->count() === 1 ? 'single' : '' }}">
            @foreach ($all as $img)<figure><img src="{{ $img->url }}" alt="{{ $img->alt ?? '' }}">@if ($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif</figure>@endforeach
        </div>
    </section>
    @if ($process && ($p->process || $proc->isNotEmpty()))
    <section class="page">
        <h2>{{ $p->title }}: {{ $S['label_process'] }}</h2>
        @foreach ($para($p->process) as $t)@if ($t)<p>{!! nl2br(e($t)) !!}</p>@endif @endforeach
        <div class="imgs">@foreach ($proc as $img)<figure><img src="{{ $img->url }}" alt="">@if ($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif</figure>@endforeach</div>
    </section>
    @endif
@endforeach
</div>
</body>
</html>
