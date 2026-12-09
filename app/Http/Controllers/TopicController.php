<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index()
    {
        return view('topics.index', [
            'topics' => Topic::withCount('tickets')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:30', 'unique:topics,name'],
        ]);

        Topic::create($validated);

        return redirect()->route('topics.index')->with('message', 'Topic added.');
    }

    public function destroy(Topic $topic)
    {
        if ($topic->tickets()->exists()) {
            return back()->with('message', 'Cannot remove a topic that still has tickets.');
        }

        $topic->delete();

        return redirect()->route('topics.index')->with('message', 'Topic removed.');
    }

    public function show(Topic $topic)
    {
        return view('topics.show', [
            'topic' => $topic,
            'tickets' => $topic->tickets()->orderBy('id')->get(),
        ]);
    }
}
