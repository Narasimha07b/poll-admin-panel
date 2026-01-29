@extends('layouts.app')

@section('title', 'Polls')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>All Polls</h1>
        <a href="{{ route('polls.create') }}" class="btn btn-primary">Create New Poll</a>
    </div>

    @if($polls->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Options</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($polls as $poll)
                    <tr>
                        <td>{{ $poll->question }}</td>
                        <td>
                            <ul style="margin: 0; padding-left: 1.5rem;">
                                @foreach($poll->options as $option)
                                    <li>{{ $option->option_text }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            @if($poll->status === 'active')
                                <span class="badge badge-active">Active</span>
                            @else
                                <span class="badge badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                @if($poll->status === 'inactive')
                                    <form method="POST" action="{{ route('polls.activate', $poll) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success" style="padding: 0.5rem 1rem;">Activate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('polls.deactivate', $poll) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Deactivate</button>
                                    </form>
                                @endif
                                <a href="{{ route('polls.edit', $poll) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Edit</a>
                                <a href="{{ route('admin.votes.index', $poll) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Manage Votes</a>
                                <form method="POST" action="{{ route('polls.destroy', $poll) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this poll?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #6b7280; text-align: center; padding: 2rem;">No polls created yet. <a href="{{ route('polls.create') }}">Create your first poll</a>!</p>
    @endif
</div>
@endsection
