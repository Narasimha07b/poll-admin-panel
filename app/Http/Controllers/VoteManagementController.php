<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Vote;
use App\Models\VoteHistory;
use Illuminate\Http\Request;

class VoteManagementController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of votes for a specific poll.
     */
    public function index(Request $request, Poll $poll)
    {
        $votes = Vote::where('poll_id', $poll->id)
            ->with('option')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.votes.index', compact('poll', 'votes'));
    }

    /**
     * Display all votes across all polls.
     */
    public function all()
    {
        $votes = Vote::with(['poll', 'option'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.votes.all', compact('votes'));
    }

    /**
     * Release a vote by IP address (delete vote and log to history).
     */
    public function release(Request $request, Poll $poll)
    {
        $request->validate([
            'ip_address' => 'required|ip',
        ]);

        $ipAddress = $request->ip_address;

        // Find the vote for this poll and IP
        $vote = Vote::where('poll_id', $poll->id)
            ->where('ip_address', $ipAddress)
            ->first();

        if (!$vote) {
            return redirect()->route('admin.votes.index', $poll)
                ->with('error', 'No vote found for this IP address.');
        }

        // CRITICAL: Create history BEFORE deleting vote
        VoteHistory::create([
            'poll_id' => $poll->id,
            'old_option' => $vote->option_id,
            'new_option' => null, // Release means no reassignment
            'ip_address' => $ipAddress,
            'released_at' => now(),
        ]);

        // Delete the vote (allows IP to vote again)
        $vote->delete();

        return redirect()->route('admin.votes.index', $poll)
            ->with('success', 'Vote released successfully. The IP address can now vote again.');
    }
}
