<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · {{ $site['site_name'] }}</title>
    <meta name="robots" content="noindex">
    @vite('resources/css/admin.css')
</head>
<body>
<div class="shell">
    <aside>
        <h2>{{ $site['site_name'] }}</h2>
        <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dashboard</a>
        <a href="{{ route('admin.projects.index') }}" @class(['on' => request()->routeIs('admin.projects.*')])>Projects</a>
        <a href="{{ route('admin.entries.index') }}" @class(['on' => request()->routeIs('admin.entries.*')])>Resume &amp; awards</a>
        <a href="{{ route('admin.settings.edit') }}" @class(['on' => request()->routeIs('admin.settings.*')])>Site settings</a>
        <a href="{{ route('admin.messages.index') }}" @class(['on' => request()->routeIs('admin.messages.*')])>Messages</a>
        <a href="{{ route('admin.export.index') }}" @class(['on' => request()->routeIs('admin.export.*')])>PDF export</a>
        <a href="{{ route('home') }}" target="_blank">View site ↗</a>
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn light sm">Log out</button></form>
    </aside>
    <main>
        @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="panel"><b>Please fix the following:</b><ul>@foreach ($errors->all() as $e)<li class="err">{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
