@extends('layouts.admin')
@section('content')
<h1>Dashboard</h1>
@if ($defaultPassword)
    <div class="warn"><b>Change your password.</b> You're still using the default one. Do it at the bottom of this page before putting the site online.</div>
@endif
<div class="stats">
    <div class="stat"><b>{{ $projectCount }}</b>Projects ({{ $publishedCount }} public)</div>
    <div class="stat"><b>{{ $viewTotal }}</b>Visits, last 30 days</div>
    <div class="stat"><b>{{ $unread }}</b>Unread messages</div>
</div>

<div class="panel" style="margin-top:1.5rem">
    <h2>Visits (30 days) <small class="hint">cookie-free, no personal data stored</small></h2>
    @php $max = max(1, $days->max('total')); @endphp
    <div class="bars">@foreach ($days as $d)<i style="height:{{ max(2, $d['total'] / $max * 100) }}%" title="{{ $d['date'] }}: {{ $d['total'] }}"></i>@endforeach</div>
    @if ($topPages->isEmpty())
        <p class="hint">No visits recorded yet. Your own visits while logged in aren't counted.</p>
    @else
        <table>@foreach ($topPages as $pg)<tr><td>{{ $pg->label ?: $pg->path }} <small class="hint">{{ $pg->path }}</small></td><td align="right">{{ $pg->total }}</td></tr>@endforeach</table>
    @endif
</div>

<div class="panel">
    <h2>Get started</h2>
    <ol>
        <li><a href="{{ route('admin.settings.edit') }}">Fill in your name, bio, colors and fonts</a></li>
        <li><a href="{{ route('admin.projects.create') }}">Add your first project</a> (include the brief and process!)</li>
        <li><a href="{{ route('admin.entries.index') }}">Add education, awards and testimonials</a></li>
        <li>Use <b>Unlisted</b> + the private link to send specific work to a specific school</li>
        <li><a href="{{ route('admin.export.index') }}">Export a PDF portfolio</a> for applications that require one</li>
    </ol>
</div>
<div class="panel">
    <h2>Backup</h2>
    <p>Download a zip of your database and all uploaded images. A copy is also saved automatically every night (when the scheduler runs).</p>
    <a class="btn light" href="{{ route('admin.backup') }}">Download backup</a>
</div>
<form class="panel" method="post" action="{{ route('admin.account.update') }}">
    @csrf @method('PUT')
    <h2>Change password</h2>
    <div class="grid3">
        <label>Current password <input type="password" name="current_password" required></label>
        <label>New password (10+ chars) <input type="password" name="password" required></label>
        <label>Confirm <input type="password" name="password_confirmation" required></label>
    </div>
    <button class="btn">Update password</button>
</form>
@endsection
