@extends('layouts.app')

@section('title', 'Manage Votes - ' . $poll->question)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1>Manage Votes</h1>
            <p style="color: #6b7280; margin-top: 0.5rem;">Poll: {{ $poll->question }}</p>
        </div>
        <div>
            <a href="{{ route('polls.index') }}" class="btn btn-secondary">Back to Polls</a>
            <a href="{{ route('admin.votes.all') }}" class="btn btn-secondary">View All Votes</a>
        </div>
    </div>

    @if($votes->count() > 0)
        <div style="margin-bottom: 1rem;">
            <strong>Total Votes: {{ $votes->count() }}</strong>
        </div>

        <table class="table">
            <thead>
                <tr>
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
                            <code style="background: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 4px;">
                                {{ $vote->ip_address }}
                            </code>
                        </td>
                        <td>{{ $vote->option->option_text }}</td>
                        <td>{{ $vote->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.votes.release', $poll) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to release this vote? The IP address will be able to vote again.');">
                                @csrf
                                <input type="hidden" name="ip_address" value="{{ $vote->ip_address }}">
                                <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">Release Vote</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #6b7280; text-align: center; padding: 2rem;">No votes recorded for this poll yet.</p>
    @endif
</div>

<div class="card">
    <h2 style="margin-bottom: 1rem;">Release Vote by IP</h2>
    <form method="POST" action="{{ route('admin.votes.release', $poll) }}" onsubmit="return confirm('Are you sure you want to release this vote? The IP address will be able to vote again.');">
        @csrf
        <div class="form-group">
            <label for="ip_address">IP Address</label>
            <input type="text" id="ip_address" name="ip_address" class="form-control" placeholder="192.168.1.1" required>
            <small style="color: #6b7280; display: block; margin-top: 0.5rem;">Enter the IP address to release its vote for this poll.</small>
        </div>
        <button type="submit" class="btn btn-danger">Release Vote</button>
    </form>
</div>
@endsection
