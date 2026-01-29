<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'status',
    ];

    /**
     * Get the options for the poll.
     */
    public function options()
    {
        return $this->hasMany(PollOption::class);
    }

    /**
     * Get the votes for the poll.
     */
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    /**
     * Get the vote histories for the poll.
     */
    public function voteHistories()
    {
        return $this->hasMany(VoteHistory::class);
    }

    /**
     * Scope to get active poll.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
