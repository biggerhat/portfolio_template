@extends('layouts.site')
@section('title', 'Contact —')
@section('content')
<div class="wrap section">
    <h1>Contact</h1>
    <p class="lead">{{ $site['contact_intro'] }}</p>
    @if ($site['contact_email'])<p>Or email me directly: <a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a></p>@endif

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
    <form class="contact" method="post" action="{{ route('contact.send') }}">
        @csrf
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <label>Name <input name="name" value="{{ old('name') }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
        <label>Message <textarea name="message" rows="6" required>{{ old('message') }}</textarea>@error('message')<span class="err">{{ $message }}</span>@enderror</label>
        <div><button class="btn" type="submit">Send message</button></div>
    </form>
</div>
@endsection
