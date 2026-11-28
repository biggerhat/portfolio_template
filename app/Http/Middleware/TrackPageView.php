<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Tiny privacy-friendly analytics: daily counters per path. No cookies, IPs or user agents stored. */
class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($request->isMethod('GET') && $response->getStatusCode() === 200
                && ! $request->user()
                && ! preg_match('/bot|crawl|spider|slurp|preview|curl|wget/i', (string) $request->userAgent())) {
                $project = $request->route()?->parameter('project');
                $shared = $request->route()?->getName() === 'projects.share';

                $path = $shared ? '/private-link/'.$project->id : '/'.ltrim($request->path(), '/');
                $label = $shared ? 'Private link: '.$project->title : (is_object($project) ? $project->title : null);

                $row = PageView::firstOrCreate(
                    ['path' => $path, 'viewed_on' => today()->toDateString()],
                    ['label' => $label, 'count' => 0]
                );
                $row->increment('count');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }
}
