@extends('layouts.admin')
@section('content')
<h1>Resume &amp; awards</h1>
<p class="hint">These appear on your About page.</p>
@foreach (\App\Models\Entry::SECTIONS as $key => $label)
<div class="panel">
    <h2>{{ $label }} <a class="btn sm" href="{{ route('admin.entries.create', ['section' => $key]) }}">+ Add</a></h2>
    @forelse ($entries[$key] ?? [] as $e)
        <p>
            <b>{{ $e->title }}</b> @if ($e->period)<span class="badge">{{ $e->period }}</span>@endif @if ($e->subtitle)<span class="hint">{{ $e->subtitle }}</span>@endif
            <span class="row-actions" style="display:inline-flex;margin-left:.5rem">
                <a class="btn light sm" href="{{ route('admin.entries.edit', $e) }}">Edit</a>
                <form method="post" action="{{ route('admin.entries.destroy', $e) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn danger sm">Delete</button></form>
            </span>
        </p>
    @empty
        <p class="hint">Nothing yet.</p>
    @endforelse
</div>
@endforeach
@endsection
