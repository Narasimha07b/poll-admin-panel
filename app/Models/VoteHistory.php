<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoteHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'old_option',
        'new_option',
        'ip_address',
        'released_at',
    ];

    protected $casts = [
        'released_at' => 'datetime',
    ];

    /**
     * Get the poll that this history belongs to.
     */
    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get the old option that was voted for.
     */
    public function oldOption()
    {
        return $this->belongsTo(PollOption::class, 'old_option');
    }

    /**
     * Get the new option (if reassigned, otherwise null).
     */
    public function newOption()
    {
        return $this->belongsTo(PollOption::class, 'new_option');
    }
}
