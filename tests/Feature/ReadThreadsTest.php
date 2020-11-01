<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadThreadsTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        $this->thread = Thread::factory()->create();
    }

    /** @test */
    function a_user_can_view_all_threads()
    {
        $response = $this->get('/threads');
        $response->assertOk()->assertSee($this->thread->title);
    }

    /** @test */
    function a_user_can_read_single_thread()
    {
        $response = $this->get($this->thread->path());
        $response->assertOk()->assertSee($this->thread->title);
    }

    /** @test */
    function a_user_can_read_replies_that_are_associated_with_a_thread()
    {
        $reply = create(Reply::class, ['thread_id' => $this->thread->id]);

        $this->assertDatabaseHas('replies', [
            'id' => $reply->id,
            'thread_id' => $reply->thread_id,
            'body' => $reply->body
            ]);
        $this->assertEquals(1, $reply->thread->fresh()->replies_count);
    }

    /** @test */
    function a_user_can_filter_threads_according_to_a_channel()
    {
        $channel = create(Channel::class);
        $threadInChannel = create(Thread::class, ['channel_id' => $channel->id]);
        $threadNotInChannel = create(Thread::class);

        $this->get('/threads/' . $channel->slug)
            ->assertSee($threadInChannel->title)
            ->assertDontSee($threadNotInChannel->title);
    }

    /** @test */
    function a_user_can_filter_threads_by_any_username()
    {
        $this->signIn(create(User::class, ['username' => 'TechnoBeceT']));

        $threadByTechnoBeceT = create(Thread::class, ['user_id' => auth()->id()]);
        $threadNotByTechnoBeceT = create(Thread::class);

        $this->get('/threads?by=TechnoBeceT')
            ->assertSee($threadByTechnoBeceT->title)
            ->assertDontSee($threadNotByTechnoBeceT->title);
    }

    /** @test */
    function a_user_can_filter_threads_by_popularity()
    {
        $threadWithTwoReplies = create(Thread::class);
        create(Reply::class, ['thread_id' => $threadWithTwoReplies->id], 2);

        $threadWithThreeReplies = create(Thread::class);
        create(Reply::class, ['thread_id' => $threadWithThreeReplies->id], 3);

        $threadWithNoReplies = $this->thread;

        $response = $this->getJson('threads?popular=1')->json();

        $this->assertEquals([3,2, 0], array_column($response['data'], 'replies_count'));
    }

    /** @test */
    function a_user_can_filter_threads_by_those_that_unanswered()
    {
        $thread = create(Thread::class);
        create(Reply::class, ['thread_id' => $thread->id]);

        $response = $this->getJson('threads?unanswered=1')->json();

        $this->assertCount(1, $response['data']);
    }

    /** @test */
    function a_user_can_request_all_replies_for_a_given_thread()
    {
        create(Reply::class, ['thread_id' => $this->thread->id], 40);

        $response = $this->getJson($this->thread->path() . '/replies')->json();

        $this->assertCount(20, $response['data']);
        $this->assertEquals(40, $response['total']);
    }
}
