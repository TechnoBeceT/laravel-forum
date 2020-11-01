<?php

namespace Tests\Feature;

use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class MentionUsersTest extends TestCase
{
    use DatabaseMigrations;

    /** @test */
    function mentioned_users_in_a_reply_are_notified()
    {
        $john = create(User::class, ['username' => 'JohnDoe']);

        $this->signIn($john);

        $jane = create(User::class, ['username' => 'JaneDoe']);

        $thread = create(Thread::class);

        $reply = make(Reply::class, [
            'user_id'   => $jane->id,
            'body' => '@JohnDoe look at this. Also @FrankDoe.'
        ]);

        $this->post($thread->path() . '/replies', $reply->toArray());

        $this->assertCount(1, $john->notifications);
    }

    /** @test */
    function it_can_fetch_all_mentioned_users_starting_with_the_given_characters()
    {
        create(User::class, ['username' => 'johndoe']);
        create(User::class, ['username' => 'johndoe2']);
        create(User::class, ['username' => 'janedoe']);
        $results = $this->json('GET', '/api/users?username=john');
        $this->assertCount(2, $results->json());
    }
}
