<?php

namespace Database\Seeders;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create sample poll with 3 options
        $poll = Poll::create([
            'question' => 'What is your favorite programming language?',
            'status' => 'active',
        ]);

        PollOption::create([
            'poll_id' => $poll->id,
            'option_text' => 'PHP',
        ]);

        PollOption::create([
            'poll_id' => $poll->id,
            'option_text' => 'JavaScript',
        ]);

        PollOption::create([
            'poll_id' => $poll->id,
            'option_text' => 'Python',
        ]);
    }
}
