<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Entry;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    public function home()
    {
        $featured = Project::published()->where('is_featured', true)->with('images')->ordered()->take(9)->get();

        if ($featured->isEmpty()) {
            $featured = Project::published()->with('images')->ordered()->take(6)->get();
        }

        return view('site.home', compact('featured'));
    }

    public function projects(Request $request)
    {
        $categories = Project::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $category = $request->query('category');

        $projects = Project::published()->with('images')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->ordered()->get();

        return view('site.projects', compact('projects', 'categories', 'category'));
    }

    /** Public project page (/work/slug). Unlisted projects are not reachable here. */
    public function show(Project $project)
    {
        return $this->render($project, viaToken: false);
    }

    /** Private share link (/p/token) for unlisted (or public) projects. */
    public function share(Project $project)
    {
        return $this->render($project, viaToken: true);
    }

    public function unlock(Request $request, Project $project)
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! $project->access_password || ! Hash::check($request->input('password'), $project->access_password)) {
            return back()->withErrors(['password' => 'Wrong password.']);
        }

        $request->session()->put("unlocked.{$project->id}", true);

        return redirect($request->input('via') === 'token' ? $project->share_url : route('projects.show', $project));
    }

    private function render(Project $project, bool $viaToken)
    {
        if (! auth()->check()) {
            abort_if($project->visibility === 'draft', 404);
            abort_if($project->visibility === 'unlisted' && ! $viaToken, 404);

            if ($project->access_password && ! session("unlocked.{$project->id}")) {
                return view('site.locked', ['project' => $project, 'via' => $viaToken ? 'token' : 'slug']);
            }
        }

        $project->load('images');
        $others = Project::published()->where('id', '!=', $project->id)->ordered()->get();
        $next = $project->visibility === 'public'
            ? ($others->firstWhere('sort_order', '>=', $project->sort_order) ?? $others->first())
            : null;

        return view('site.project', compact('project', 'next', 'viaToken'));
    }

    public function about()
    {
        abort_unless(Setting::enabled('show_about'), 404);
        $entries = Entry::orderBy('sort_order')->orderByDesc('id')->get()->groupBy('section');

        return view('site.about', compact('entries'));
    }

    public function contact()
    {
        abort_unless(Setting::enabled('show_contact'), 404);

        return view('site.contact');
    }

    public function sendContact(Request $request)
    {
        abort_unless(Setting::enabled('show_contact'), 404);

        if ($request->filled('website')) {   // honeypot
            return back()->with('status', 'Thanks! Your message has been sent.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data);

        try {
            $to = Setting::get('contact_email') ?: User::query()->value('email');
            Mail::raw("From: {$data['name']} <{$data['email']}>\n\n{$data['message']}", function ($m) use ($to, $data) {
                $m->to($to)->replyTo($data['email'], $data['name'])->subject('New portfolio message from '.$data['name']);
            });
        } catch (\Throwable $e) {
            report($e);   // the message is still saved in Admin → Messages
        }

        return back()->with('status', 'Thanks! Your message has been sent.');
    }
}
