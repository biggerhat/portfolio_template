<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entry;
use App\Models\Project;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export', ['projects' => Project::ordered()->get()]);
    }

    /** A clean, print-optimised page: use the browser's "Save as PDF". */
    public function print(Request $request)
    {
        $ids = (array) $request->query('ids', []);
        $projects = Project::with('images')->whereIn('id', $ids)->ordered()->get();
        abort_if($projects->isEmpty(), 404);

        return view('admin.print', [
            'projects' => $projects,
            'entries' => Entry::orderBy('sort_order')->orderByDesc('id')->get()->groupBy('section'),
            'cover' => $request->boolean('cover', true),
            'process' => $request->boolean('process', true),
        ]);
    }
}
