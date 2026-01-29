@extends('layouts.app')

@section('title', 'All Votes')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>All Votes</h1>
        <div>
            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Back to Polls</a>
        </div>
    </div>

    @if($votes->count() > 0)
        <div style="margin-bottom: 1rem;">
            <strong>Total Votes: {{ $votes->total() }}</strong>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Poll</th>
                    <th>IP Address</th>
                    <th>Option Voted</th>
                    <th>Voted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($votes as $vote)
                    <tr>
                        <td>
                            <a href="{{ route('polls.edit', $vote->poll) }}" style="color: #2563eb; text-decoration: none;">
                                {{ Str::limit($vote->poll->question, 50) }}
                            </a>
                        </td>
                        <td>
                            <code style="background: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 4px;">
                                {{ $vote->ip_address }}
                            </code>
                        </td>
                        <td>{{ $vote->option->option_text }}</td>
                        <td>{{ $vote->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('admin.votes.index', $vote->poll) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Manage</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem;">
            {{ $votes->links() }}
        </div>
    @else
        <p style="color: #6b7280; text-align: center; padding: 2rem;">No votes recorded yet.</p>
    @endif
</div>
@endsection
