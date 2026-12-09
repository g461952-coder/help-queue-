@extends('layouts.app')

@section('title', 'Topics')

@section('content')
    <h1>Topics</h1>

    <form method="POST" action="{{ route('topics.store') }}">
        @csrf
        <input name="name" placeholder="New topic" value="{{ old('name') }}">
        <button type="submit">Add</button>
        @error('name') <br><small class="error">{{ $message }}</small> @enderror
    </form>

    <ul>
        @foreach ($topics as $topic)
            <li>
                {{ $topic->name }} ({{ $topic->tickets_count }} {{ $topic->tickets_count === 1 ? 'ticket' : 'tickets' }})
                @if ($topic->tickets_count === 0)
                    <form method="POST" action="{{ route('topics.destroy', $topic) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Remove</button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>
@endsection