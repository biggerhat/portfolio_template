@extends('layouts.admin')
@section('content')
@php $editing = $entry->exists; $o = fn ($k) => old($k, $entry->$k); @endphp
<h1>{{ $editing ? 'Edit entry' : 'New entry' }}</h1>
<form class="panel" method="post" action="{{ $editing ? route('admin.entries.update', $entry) : route('admin.entries.store') }}">
    @csrf @if ($editing) @method('PUT') @endif
    <label>Section <select name="section">@foreach (\App\Models\Entry::SECTIONS as $k => $l)<option value="{{ $k }}" @selected($o('section') === $k)>{{ $l }}</option>@endforeach</select></label>
    <label>Title <small>School, award name, role, or the person's name for a testimonial</small><input name="title" value="{{ $o('title') }}" required></label>
    <div class="grid2">
        <label>Subtitle <small>Organization, course, or the person's role</small><input name="subtitle" value="{{ $o('subtitle') }}"></label>
        <label>Period <small>e.g. 2023–Present, May 2025</small><input name="period" value="{{ $o('period') }}"></label>
    </div>
    <label>Details <small>For testimonials, put the quote here</small><textarea name="body" rows="4">{{ $o('body') }}</textarea></label>
    <label style="max-width:200px">Sort order <small>Lower first</small><input type="number" name="sort_order" min="0" value="{{ $o('sort_order') ?? 0 }}"></label>
    <button class="btn">Save</button> <a class="btn light" href="{{ route('admin.entries.index') }}">Cancel</a>
</form>
@endsection
