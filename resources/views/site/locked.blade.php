@extends('layouts.site')
@section('title', 'Private project —')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
<div class="wrap section">
    <h1>{{ $project->title }}</h1>
    <p class="lead">This project is password protected.</p>
    <form class="contact" method="post" action="{{ route('projects.unlock', $project->share_token) }}">
        @csrf
        <input type="hidden" name="via" value="{{ $via }}">
        <label>Password <input type="password" name="password" required autofocus>@error('password')<span class="err">{{ $message }}</span>@enderror</label>
        <div><button class="btn">View project</button></div>
    </form>
</div>
@endsection
