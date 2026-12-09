<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $topicId = $request->integer('topic');

        $waiting = Ticket::with('topic')->waiting()
            ->when($topicId, fn ($q) => $q->where('topic_id', $topicId))
            ->get();

        return view('tickets.index', [
            'helping' => Ticket::with('topic')->helping()->get(),
            'waiting' => $waiting,
            'doneCount' => Ticket::where('status', 'done')->count(),
            'topics' => Topic::orderBy('name')->get(),
            'activeTopic' => $topicId,
        ]);
    }

    public function create()
    {
        return view('tickets.create', [
            'topics' => Topic::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'topic_id' => ['required', 'exists:topics,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Ticket::create($validated);

        return redirect()->route('tickets.index')->with('message', 'You are in the queue!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('topic');
        $ahead = Ticket::waiting()->where('id', '<', $ticket->id)->count();

        return view('tickets.show', ['ticket' => $ticket, 'ahead' => $ahead]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Ticket::STATUSES)],
        ]);

        $ticket->status = $validated['status'];
        $ticket->save();

        return redirect()->route('tickets.show', $ticket)->with('message', 'Status updated.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')->with('message', 'Ticket removed.');
    }
}