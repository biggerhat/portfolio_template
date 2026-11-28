@extends('layouts.admin')
@section('content')
<h1>Messages</h1>
@forelse ($messages as $m)
    <div class="panel">
        <b>{{ $m->name }}</b> · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a> · <small>{{ $m->created_at->diffForHumans() }}</small>
        <p>{!! nl2br(e($m->message)) !!}</p>
        <form method="post" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="btn danger sm">Delete</button></form>
    </div>
@empty
    <div class="panel">No messages yet.</div>
@endforelse
{{ $messages->links() }}
@endsection
