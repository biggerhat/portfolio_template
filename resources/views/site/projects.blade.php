@extends('layouts.site')
@section('title', $site['nav_work_label'].' —')
@section('content')
<div class="wrap section">
    <h1>{{ $site['nav_work_label'] }}</h1>
    @if ($site['show_filters'] === '1' && $categories->count() > 1)
        <div class="filters">
            <a class="chip {{ $category ? '' : 'on' }}" href="{{ route('projects.index') }}">All</a>
            @foreach ($categories as $c)
                <a class="chip {{ $category === $c ? 'on' : '' }}" href="{{ route('projects.index', ['category' => $c]) }}">{{ $c }}</a>
            @endforeach
        </div>
    @endif
    @if ($projects->isEmpty())
        <div class="empty">Nothing here yet.</div>
    @else
        @include('site._grid')
    @endif
</div>
@endsection
