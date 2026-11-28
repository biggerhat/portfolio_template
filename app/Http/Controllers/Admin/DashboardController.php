<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $since = today()->subDays(29);
        $perDay = PageView::where('viewed_on', '>=', $since)->selectRaw('viewed_on, sum(count) as total')->groupBy('viewed_on')
            ->pluck('total', 'viewed_on')->mapWithKeys(fn ($v, $k) => [substr($k, 0, 10) => (int) $v]);

        $days = collect(range(0, 29))->map(fn ($i) => [
            'date' => $since->copy()->addDays($i)->toDateString(),
            'total' => $perDay[$since->copy()->addDays($i)->toDateString()] ?? 0,
        ]);

        return view('admin.dashboard', [
            'projectCount' => Project::count(),
            'publishedCount' => Project::published()->count(),
            'unread' => ContactMessage::whereNull('read_at')->count(),
            'recent' => Project::latest()->take(5)->get(),
            'days' => $days,
            'viewTotal' => $days->sum('total'),
            'topPages' => PageView::where('viewed_on', '>=', $since)
                ->selectRaw('path, max(label) as label, sum(count) as total')->groupBy('path')->orderByDesc('total')->take(8)->get(),
            'defaultPassword' => Hash::check('change-me-please', auth()->user()->password),
        ]);
    }
}
