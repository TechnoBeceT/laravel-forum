<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Creating sample users...');
        User::factory()->count(200)->create();
        $this->command->info('Creating sample channels...');
        $channels = Channel::factory()->count(5)->create();
        $this->command->info('Creating sample threads...');
        $channels->each(function ($channel) {
            Thread::factory()->count(20)->create([
                'user_id'    => User::inRandomOrder()->first()->id,
                'channel_id' => $channel->id
                ]);
        });
        $this->command->info('Creating sample replies...');
        $threads = Thread::all();
        $threads->each(function ($thread) {
            Reply::factory()->count(40)->create([
                'user_id'   => User::inRandomOrder()->first()->id,
                'thread_id' => $thread->id
            ]);
        });
        $this->command->info('Creating sample unanswered threads...');
        $channels->each(function ($channel) {
            Thread::factory()->count(1)->create([
                'user_id'    => User::inRandomOrder()->first()->id,
                'channel_id' => $channel->id
                ]);
        });
    }
}
