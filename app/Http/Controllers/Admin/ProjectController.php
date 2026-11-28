<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    private const IMAGE_RULE = ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:15360'];

    public function __construct(private ImageProcessor $images) {}

    public function index()
    {
        return view('admin.projects.index', ['projects' => Project::withCount('images')->ordered()->get()]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project(['visibility' => 'public', 'layout' => 'stack', 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Project::uniqueSlug($data['title']);
        $data = array_merge($data, $this->passwordData($request, null), $this->coverData($request));

        $project = Project::create($data);
        $this->saveImages($request, $project);

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project created.');
    }

    public function edit(Project $project)
    {
        $project->load('images');

        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request);

        if ($project->title !== $data['title'] && $request->boolean('regenerate_slug')) {
            $data['slug'] = Project::uniqueSlug($data['title'], $project->id);
        }

        if ($request->boolean('reset_share_link')) {
            $data['share_token'] = Str::random(32);
        }

        if ($request->hasFile('cover') || $request->boolean('remove_cover')) {
            $this->images->delete($project->cover_image, $project->cover_thumb);
            $data = array_merge($data, ['cover_image' => null, 'cover_thumb' => null], $this->coverData($request));
        }

        $data = array_merge($data, $this->passwordData($request, $project));
        $project->update($data);

        foreach ((array) $request->input('images', []) as $id => $row) {
            $project->images()->whereKey($id)->update([
                'caption' => $row['caption'] ?? null,
                'alt' => $row['alt'] ?? null,
                'kind' => ($row['kind'] ?? 'final') === 'process' ? 'process' : 'final',
                'sort_order' => (int) ($row['sort_order'] ?? 0),
            ]);
        }

        $this->saveImages($request, $project);

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project saved.');
    }

    public function destroy(Project $project)
    {
        $project->load('images');
        $project->purgeFiles();
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }

    public function destroyImage(Project $project, ProjectImage $image)
    {
        abort_unless($image->project_id === $project->id, 404);

        $this->images->delete($image->path, $image->thumb_path);
        $image->delete();

        return back()->with('status', 'Image removed.');
    }

    /** AJAX: persist drag-and-drop order of the project list. */
    public function reorder(Request $request)
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];

        foreach (array_values($ids) as $i => $id) {
            Project::whereKey($id)->update(['sort_order' => $i]);
        }

        return response()->json(['ok' => true]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:60'],
            'client' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'brief' => ['nullable', 'string', 'max:10000'],
            'process' => ['nullable', 'string', 'max:20000'],
            'outcome' => ['nullable', 'string', 'max:10000'],
            'tools' => ['nullable', 'string', 'max:200'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'videos' => ['nullable', 'string', 'max:2000', function ($attr, $value, $fail) {
                foreach (preg_split('/\R/', (string) $value) as $line) {
                    if (trim($line) !== '' && ! filter_var(trim($line), FILTER_VALIDATE_URL)) {
                        $fail('Each video line must be a full URL (YouTube or Vimeo).');
                    }
                }
            }],
            'layout' => ['required', 'in:'.implode(',', array_keys(Project::LAYOUTS))],
            'visibility' => ['required', 'in:'.implode(',', array_keys(Project::VISIBILITIES))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'cover' => ['nullable', ...self::IMAGE_RULE],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => self::IMAGE_RULE,
            'process_gallery' => ['nullable', 'array', 'max:30'],
            'process_gallery.*' => self::IMAGE_RULE,
            'access_password' => ['nullable', 'string', 'min:4', 'max:100'],
        ]);

        unset($data['cover'], $data['gallery'], $data['process_gallery'], $data['access_password']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function passwordData(Request $request, ?Project $project): array
    {
        if ($request->boolean('clear_password')) {
            return ['access_password' => null];
        }

        return $request->filled('access_password')
            ? ['access_password' => Hash::make($request->input('access_password'))]
            : [];
    }

    private function coverData(Request $request): array
    {
        if (! $request->hasFile('cover')) {
            return [];
        }
        $stored = $this->images->store($request->file('cover'), 'projects');

        return ['cover_image' => $stored['path'], 'cover_thumb' => $stored['thumb']];
    }

    private function saveImages(Request $request, Project $project): void
    {
        $next = (int) $project->images()->max('sort_order') + 1;

        foreach (['gallery' => 'final', 'process_gallery' => 'process'] as $field => $kind) {
            foreach ($request->file($field, []) as $file) {
                $stored = $this->images->store($file, 'projects');
                $project->images()->create([
                    'path' => $stored['path'],
                    'thumb_path' => $stored['thumb'],
                    'kind' => $kind,
                    'sort_order' => $next++,
                ]);
            }
        }
    }
}
