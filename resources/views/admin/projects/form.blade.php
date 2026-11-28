@extends('layouts.admin')
@section('content')
@php $editing = $project->exists; $o = fn ($k) => old($k, $project->$k); @endphp
<h1>{{ $editing ? 'Edit project' : 'New project' }}</h1>

<form method="post" enctype="multipart/form-data"
      action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="panel">
        <h2>Details</h2>
        <label>Title <input name="title" value="{{ $o('title') }}" required></label>
        <label>Short summary <small>Shown at the top of the project page and in link previews (max 300 chars)</small>
            <input name="summary" value="{{ $o('summary') }}" maxlength="300"></label>
        <label>Description <small>Blank line = new paragraph</small>
            <textarea name="description" rows="6">{{ $o('description') }}</textarea></label>
        <div class="grid3">
            <label>Category <input name="category" value="{{ $o('category') }}" placeholder="e.g. Branding, Poster, Illustration"></label>
            <label>Client / course <input name="client" value="{{ $o('client') }}"></label>
            <label>Year <input type="number" name="year" value="{{ $o('year') }}"></label>
        </div>
        <div class="grid2">
            <label>Tools <small>Comma separated</small><input name="tools" value="{{ $o('tools') }}" placeholder="Illustrator, Photoshop"></label>
            <label>External link <small>Behance, live site, etc.</small><input type="url" name="external_url" value="{{ $o('external_url') }}"></label>
        </div>
    </div>

    <div class="panel">
        <h2>{{ $site['label_brief'] }} / {{ $site['label_process'] }} / {{ $site['label_outcome'] }} <small class="hint">(labels can be changed in Site settings)</small></h2>
        <label>{{ $site['label_brief'] }} <small>What was the problem or assignment? Who was it for?</small><textarea name="brief" rows="4">{{ $o('brief') }}</textarea></label>
        <label>{{ $site['label_process'] }} <small>How you got there: research, sketches, iterations. Add visuals below as “process images”.</small><textarea name="process" rows="6">{{ $o('process') }}</textarea></label>
        <label>{{ $site['label_outcome'] }} <small>What happened? What did you learn?</small><textarea name="outcome" rows="4">{{ $o('outcome') }}</textarea></label>
    </div>

    <div class="panel">
        <h2>Visibility</h2>
        <label>Who can see this project?
            <select name="visibility">@foreach (\App\Models\Project::VISIBILITIES as $k => $l)<option value="{{ $k }}" @selected($o('visibility') === $k)>{{ $l }}</option>@endforeach</select></label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked($o('is_featured'))> Featured on home page</label>
        <label>Password <small>Optional. {{ $project->access_password ? 'A password is currently set. Leave blank to keep it.' : 'Visitors must enter it to view this project.' }}</small>
            <input type="text" name="access_password" autocomplete="off" minlength="4"></label>
        @if ($project->access_password)<label class="check"><input type="checkbox" name="clear_password" value="1"> Remove password</label>@endif
        @if ($editing)
            <label>Private share link <small>Send this to a specific school. Works for unlisted projects; hidden from search engines.</small>
                <span class="copy"><input id="share" readonly value="{{ $project->share_url }}"><button class="btn light sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('share').value);this.textContent='Copied!'">Copy</button></span></label>
            <label class="check"><input type="checkbox" name="reset_share_link" value="1"> Generate a new private link (old one stops working)</label>
            <label class="check"><input type="checkbox" name="regenerate_slug" value="1"> Update public URL to match new title (currently /work/{{ $project->slug }})</label>
        @endif
        <label style="max-width:200px">Sort order <small>Lower numbers show first. Easier: drag rows on the Projects list.</small><input type="number" name="sort_order" min="0" value="{{ $o('sort_order') }}"></label>
    </div>

    <div class="panel">
        <h2>Cover image</h2>
        @if ($project->cover_image)
            <div class="current"><img src="{{ $project->thumb_url }}" alt="">
                <label class="check" style="margin:0"><input type="checkbox" name="remove_cover" value="1"> Remove</label></div>
        @endif
        <label>Upload cover <small>Used on cards. If empty, the first final image is used. Images are auto-resized and converted to WebP; photo location data is stripped.</small>
            <input type="file" name="cover" accept="image/*"></label>
    </div>

    <div class="panel">
        <h2>Images</h2>
        <label>Gallery layout
            <select name="layout" style="max-width:300px">@foreach (\App\Models\Project::LAYOUTS as $k => $l)<option value="{{ $k }}" @selected($o('layout') === $k)>{{ $l }}</option>@endforeach</select></label>

        @if ($editing && $project->images->isNotEmpty())
            <p class="hint">Drag images to reorder. Switch an image between “Final work” and “Process” with its dropdown. Saved when you press Save.</p>
            <div class="imgs" id="sortable">
                @foreach ($project->images as $img)
                    <div class="item" draggable="true">
                        <span class="grip">⠿</span>
                        <img src="{{ $img->thumb_url }}" alt="">
                        <label>Type <select name="images[{{ $img->id }}][kind]"><option value="final" @selected($img->kind === 'final')>Final work</option><option value="process" @selected($img->kind === 'process')>Process</option></select></label>
                        <label>Caption <input name="images[{{ $img->id }}][caption]" value="{{ $img->caption }}"></label>
                        <label>Alt text <small>Describe it for screen readers</small><input name="images[{{ $img->id }}][alt]" value="{{ $img->alt }}"></label>
                        <input type="hidden" class="order" name="images[{{ $img->id }}][sort_order]" value="{{ $img->sort_order }}">
                        <button class="btn danger sm" type="submit" form="del-{{ $img->id }}">Remove</button>
                    </div>
                @endforeach
            </div>
            <br>
        @endif
        <div class="grid2">
            <label>Add final images <small>Up to 30 at once, 15MB each</small><input type="file" name="gallery[]" accept="image/*" multiple></label>
            <label>Add process images <small>Sketches, drafts, moodboards</small><input type="file" name="process_gallery[]" accept="image/*" multiple></label>
        </div>
        <label>Video links <small>YouTube or Vimeo, one per line</small><textarea name="videos" rows="2">{{ $o('videos') }}</textarea></label>
    </div>

    <button class="btn">{{ $editing ? 'Save changes' : 'Create project' }}</button>
    @if ($editing)<a class="btn light" href="{{ route('projects.show', $project) }}" target="_blank">Preview</a>@endif
    <a class="btn light" href="{{ route('admin.projects.index') }}">Cancel</a>
</form>

@if ($editing)
    @foreach ($project->images as $img)
        <form id="del-{{ $img->id }}" method="post" action="{{ route('admin.projects.images.destroy', [$project, $img]) }}" onsubmit="return confirm('Remove this image?')">@csrf @method('DELETE')</form>
    @endforeach
@endif

<script>
(() => {
    const box = document.getElementById('sortable'); if (!box) return;
    let dragged = null;
    const renumber = () => box.querySelectorAll('.item').forEach((el, i) => el.querySelector('.order').value = i);
    box.addEventListener('dragstart', e => { dragged = e.target.closest('.item'); dragged?.classList.add('dragging'); });
    box.addEventListener('dragend', () => { dragged?.classList.remove('dragging'); box.querySelectorAll('.over').forEach(x => x.classList.remove('over')); renumber(); });
    box.addEventListener('dragover', e => {
        e.preventDefault();
        const over = e.target.closest('.item'); if (!over || over === dragged) return;
        const r = over.getBoundingClientRect();
        const after = (e.clientX - r.left) > r.width / 2 || (e.clientY - r.top) > r.height * .7;
        box.insertBefore(dragged, after ? over.nextSibling : over);
    });
})();
</script>
@endsection
