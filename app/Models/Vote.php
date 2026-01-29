<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'option_id',
        'ip_address',
    ];

    /**
     * Get the poll that owns the vote.
     */
    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get the option that was voted for.
     */
    public function option()
    {
        return $this->belongsTo(PollOption::class, 'option_id');
    }
}
