<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\Request;

class PollController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of polls.
     */
    public function index()
    {
        $polls = Poll::with('options')->latest()->get();
        return view('polls.index', compact('polls'));
    }

    /**
     * Show the form for creating a new poll.
     */
    public function create()
    {
        return view('polls.create');
    }

    /**
     * Store a newly created poll in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        $poll = Poll::create([
            'question' => $validated['question'],
            'status' => 'inactive',
        ]);

        foreach ($validated['options'] as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
            ]);
        }

        return redirect()->route('polls.index')->with('success', 'Poll created successfully!');
    }

    /**
     * Show the form for editing the specified poll.
     */
    public function edit(Poll $poll)
    {
        $poll->load('options');
        return view('polls.edit', compact('poll'));
    }

    /**
     * Update the specified poll in storage.
     */
    public function update(Request $request, Poll $poll)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        $poll->update([
            'question' => $validated['question'],
        ]);

        // Delete existing options
        $poll->options()->delete();

        // Create new options
        foreach ($validated['options'] as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
            ]);
        }

        return redirect()->route('polls.index')->with('success', 'Poll updated successfully!');
    }

    /**
     * Activate the specified poll.
     */
    public function activate(Poll $poll)
    {
        // Deactivate all other polls first
        Poll::where('id', '!=', $poll->id)->update(['status' => 'inactive']);

        // Activate this poll
        $poll->update(['status' => 'active']);

        return redirect()->route('polls.index')->with('success', 'Poll activated successfully!');
    }

    /**
     * Deactivate the specified poll.
     */
    public function deactivate(Poll $poll)
    {
        $poll->update(['status' => 'inactive']);

        return redirect()->route('polls.index')->with('success', 'Poll deactivated successfully!');
    }

    /**
     * Remove the specified poll from storage.
     */
    public function destroy(Poll $poll)
    {
        $poll->delete();
        return redirect()->route('polls.index')->with('success', 'Poll deleted successfully!');
    }
}
