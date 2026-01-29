@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 1rem;">Admin Dashboard</h1>
    <p>Welcome to the Poll Admin Panel!</p>
    
    <div style="margin-top: 2rem;">
        <a href="{{ route('polls.create') }}" class="btn btn-primary">Create New Poll</a>
        <a href="{{ route('polls.index') }}" class="btn btn-secondary">View All Polls</a>
    </div>
</div>

@php
    $activePoll = \App\Models\Poll::active()->with('options')->first();
@endphp

@if($activePoll)
<div class="card">
    <h2 style="margin-bottom: 1rem;">Currently Active Poll</h2>
    <h3 style="margin-bottom: 0.5rem;">{{ $activePoll->question }}</h3>
    <p style="color: #6b7280; margin-bottom: 1rem;">Options:</p>
    <ul style="margin-left: 1.5rem;">
        @foreach($activePoll->options as $option)
            <li>{{ $option->option_text }}</li>
        @endforeach
    </ul>
    <div style="margin-top: 1rem;">
        <a href="{{ route('polls.index') }}" class="btn btn-secondary">Manage Polls</a>
    </div>
</div>
@else
<div class="card">
    <p style="color: #6b7280;">No active poll at the moment.</p>
</div>
@endif
@endsection
