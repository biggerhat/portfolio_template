@extends('layouts.admin')
@section('content')
<h1>Projects <a class="btn sm" href="{{ route('admin.projects.create') }}">+ New project</a></h1>
<div class="panel">
@if ($projects->isEmpty())
    <p>No projects yet. Add your first one!</p>
@else
<p class="hint">Drag the ⠿ handle to change the order shown on the site.</p>
<table id="rows">
    <tr><th></th><th></th><th>Title</th><th>Category</th><th>Images</th><th>Status</th><th></th></tr>
    @foreach ($projects as $p)
    <tr draggable="true" data-id="{{ $p->id }}">
        <td class="handle">⠿</td>
        <td>@if ($p->thumb_url)<img class="thumb" src="{{ $p->thumb_url }}" alt="">@endif</td>
        <td><a href="{{ route('admin.projects.edit', $p) }}">{{ $p->title }}</a></td>
        <td>{{ $p->category }}</td>
        <td>{{ $p->images_count }}</td>
        <td>
            <span class="badge {{ $p->visibility === 'public' ? 'ok' : '' }}">{{ ucfirst($p->visibility) }}</span>
            @if ($p->access_password)<span class="badge">🔒</span>@endif
            @if ($p->is_featured)<span class="badge star">Featured</span>@endif
        </td>
        <td class="row-actions">
            <a class="btn light sm" href="{{ route('projects.show', $p) }}" target="_blank">View</a>
            <a class="btn light sm" href="{{ route('admin.projects.edit', $p) }}">Edit</a>
            <form method="post" action="{{ route('admin.projects.destroy', $p) }}" onsubmit="return confirm('Delete this project and its images?')">@csrf @method('DELETE')<button class="btn danger sm">Delete</button></form>
        </td>
    </tr>
    @endforeach
</table>
<script>
(() => {
    const tbl = document.getElementById('rows'); let dragged = null;
    tbl.addEventListener('dragstart', e => { dragged = e.target.closest('tr'); dragged?.classList.add('dragging'); });
    tbl.addEventListener('dragover', e => {
        e.preventDefault();
        const over = e.target.closest('tr[data-id]'); if (!over || over === dragged) return;
        const r = over.getBoundingClientRect();
        over.parentNode.insertBefore(dragged, (e.clientY - r.top) > r.height / 2 ? over.nextSibling : over);
    });
    tbl.addEventListener('dragend', async () => {
        dragged?.classList.remove('dragging');
        const ids = [...tbl.querySelectorAll('tr[data-id]')].map(r => +r.dataset.id);
        await fetch('{{ route('admin.projects.reorder') }}', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
            body: JSON.stringify({ids})
        });
    });
})();
</script>
@endif
</div>
@endsection
