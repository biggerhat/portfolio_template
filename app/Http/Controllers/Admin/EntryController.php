<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entry;
use Illuminate\Http\Request;

class EntryController extends Controller
{
    public function index()
    {
        return view('admin.entries.index', [
            'entries' => Entry::orderBy('sort_order')->orderByDesc('id')->get()->groupBy('section'),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.entries.form', ['entry' => new Entry(['section' => $request->query('section', 'award')])]);
    }

    public function store(Request $request)
    {
        Entry::create($this->validated($request));

        return redirect()->route('admin.entries.index')->with('status', 'Entry added.');
    }

    public function edit(Entry $entry)
    {
        return view('admin.entries.form', compact('entry'));
    }

    public function update(Request $request, Entry $entry)
    {
        $entry->update($this->validated($request));

        return redirect()->route('admin.entries.index')->with('status', 'Entry saved.');
    }

    public function destroy(Entry $entry)
    {
        $entry->delete();

        return back()->with('status', 'Entry deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'section' => ['required', 'in:'.implode(',', array_keys(Entry::SECTIONS))],
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'period' => ['nullable', 'string', 'max:60'],
            'body' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
