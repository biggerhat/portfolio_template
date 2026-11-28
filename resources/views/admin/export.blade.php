@extends('layouts.admin')
@section('content')
<h1>PDF export</h1>
<p>Pick the projects for a print-ready portfolio. The next page opens a clean layout; use <b>Print → Save as PDF</b> in your browser.</p>
<form class="panel" method="get" action="{{ route('admin.export.print') }}" target="_blank">
    @forelse ($projects as $p)
        <label class="check"><input type="checkbox" name="ids[]" value="{{ $p->id }}" checked> {{ $p->title }} <span class="badge">{{ $p->visibility }}</span></label>
    @empty
        <p>No projects yet.</p>
    @endforelse
    <hr>
    <label class="check"><input type="checkbox" name="cover" value="1" checked> Include a cover page (name, tagline, contact, education &amp; awards)</label>
    <label class="check"><input type="checkbox" name="process" value="1" checked> Include process images and text</label>
    <button class="btn" @disabled($projects->isEmpty())>Open print view</button>
</form>
@endsection
