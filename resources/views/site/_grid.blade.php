<div class="grid">
    @foreach ($projects as $p)
        <a class="card" href="{{ route('projects.show', $p) }}">
            <div class="thumb">
                @if ($p->thumb_url)<img src="{{ $p->thumb_url }}" alt="{{ $p->title }}" loading="lazy">
                @else<div class="noimg">No image yet</div>@endif
            </div>
            <h3>{{ $p->title }}</h3>
            <small>{{ collect([$p->category, $p->year])->filter()->implode(' · ') }}</small>
        </a>
    @endforeach
</div>
