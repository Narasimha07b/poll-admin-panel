<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    /**
     * Display the active poll voting page.
     */
    public function show()
    {
        $poll = Poll::active()->with('options.votes')->first();

        if (!$poll) {
            return view('vote.show', ['poll' => null, 'message' => 'No active poll at the moment.']);
        }

        // Get vote counts for each option
        $voteCounts = Vote::where('poll_id', $poll->id)
            ->select('option_id', DB::raw('count(*) as count'))
            ->groupBy('option_id')
            ->pluck('count', 'option_id')
            ->toArray();

        // Check if current IP has already voted
        $userIp = request()->ip();
        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where('ip_address', $userIp)
            ->exists();

        $userVote = null;
        if ($hasVoted) {
            $userVote = Vote::where('poll_id', $poll->id)
                ->where('ip_address', $userIp)
                ->first();
        }

        return view('vote.show', compact('poll', 'voteCounts', 'hasVoted', 'userVote'));
    }

    /**
     * Store a vote via AJAX.
     */
    public function store(Request $request)
    {
        $request->validate([
            'poll_id' => 'required|exists:polls,id',
            'option_id' => 'required|exists:poll_options,id',
        ]);

        $pollId = $request->poll_id;
        $optionId = $request->option_id;
        $ipAddress = $request->ip();

        // Verify the option belongs to the poll
        $option = PollOption::findOrFail($optionId);
        if ($option->poll_id != $pollId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid option for this poll.'
            ], 422);
        }

        // Check if poll is active
        $poll = Poll::findOrFail($pollId);
        if ($poll->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This poll is not active.'
            ], 422);
        }

        // Server-side validation: Check if IP has already voted
        if (Vote::where('poll_id', $pollId)->where('ip_address', $ipAddress)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already voted on this poll.'
            ], 422);
        }

        // Create the vote
        try {
            $vote = Vote::create([
                'poll_id' => $pollId,
                'option_id' => $optionId,
                'ip_address' => $ipAddress,
            ]);

            // Set session flag to prevent refresh resubmission
            $request->session()->put('voted_poll_' . $pollId, true);

            // Get updated vote counts
            $voteCounts = Vote::where('poll_id', $pollId)
                ->select('option_id', DB::raw('count(*) as count'))
                ->groupBy('option_id')
                ->pluck('count', 'option_id')
                ->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Vote recorded successfully!',
                'voteCounts' => $voteCounts,
                'votedOptionId' => $optionId,
            ]);
        } catch (\Exception $e) {
            // Handle unique constraint violation (double submission protection)
            if (str_contains($e->getMessage(), 'Duplicate entry') || str_contains($e->getMessage(), 'UNIQUE constraint')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already voted on this poll.'
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while recording your vote.'
            ], 500);
        }
    }

    /**
     * Get live vote counts for a poll (AJAX endpoint).
     */
    public function results(Poll $poll)
    {
        // Verify poll is active
        if ($poll->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Poll is not active.'
            ], 422);
        }

        // Get vote counts grouped by option_id
        $voteCounts = Vote::where('poll_id', $poll->id)
            ->select('option_id', DB::raw('count(*) as count'))
            ->groupBy('option_id')
            ->pluck('count', 'option_id')
            ->toArray();

        return response()->json([
            'success' => true,
            'voteCounts' => $voteCounts,
            'totalVotes' => array_sum($voteCounts),
        ]);
    }
}
