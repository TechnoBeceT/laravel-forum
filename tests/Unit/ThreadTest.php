<?php

namespace Tests\Unit;

use App\Models\Channel;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use App\Notifications\ThreadWasUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ThreadTest extends TestCase
{
    use RefreshDatabase;

    protected $thread;

    public function setUp(): void
    {
        parent::setUp();

        $this->thread = create(Thread::class);
    }

    /** @test */
    function a_thread_has_a_path()
    {
        $this->assertEquals("/threads/{$this->thread->channel->slug}/{$this->thread->slug}", $this->thread->path());
    }

    /** @test */
    function a_thread_has_a_creator()
    {
        $this->assertInstanceOf(User::class, $this->thread->creator);
    }

    /** @test */
    function a_thread_has_replies()
    {
        $reply = create(Reply::class, ['thread_id' => $this->thread->id]);

        $this->assertTrue($this->thread->replies->contains($reply));
    }

    /** @test */
    function a_thread_can_add_a_reply()
    {
        $this->thread->addReply([
            'body' => 'Foobar',
            'user_id' => 1
        ]);

        $this->assertCount(1, $this->thread->replies);
    }

    /** @test */
    function a_thread_notifies_all_registered_subscribers_when_a_reply_is_added()
    {
        Notification::fake();

        $this->signIn()->thread->subscribe()->addReply([
            'body' => 'Foobar',
            'user_id' => create(User::class)->id,
        ]);

        Notification::assertSentTo(auth()->user(), ThreadWasUpdated::class);
    }

    /** @test */
    function a_thread_belongs_to_a_channel()
    {
        $this->assertInstanceOf(Channel::class, $this->thread->channel);
    }

    /** @test */
    function a_thread_can_be_subscribed_to()
    {
        $this->thread->subscribe($userId = 1);

        $this->assertEquals(1, $this->thread->subscriptions()->where('user_id', $userId)->count());
    }

    /** @test */
    function a_thread_can_be_unsubscribed_from()
    {
        $this->thread->unsubscribe($userId = 1);

        $this->assertEquals(0, $this->thread->subscriptions()->where('user_id', $userId)->count());
    }

    /** @test */
    function it_knows_if_the_authenticated_user_is_subscribed_to_it()
    {
        $this->signIn();

        $this->assertFalse($this->thread->isSubscribedTo);

        $this->thread->subscribe();

        $this->assertTrue($this->thread->isSubscribedTo);
    }

    /** @test */
    function a_thread_can_check_if_the_authenticated_user_has_read_all_replies()
    {
        $this->signIn();

        tap(auth()->user(), function ($user) {
            $this->assertTrue($this->thread->hasUpdatesFor($user));

            $user->read($this->thread);

            $this->assertFalse($this->thread->fresh()->hasUpdatesFor($user));
        });
    }

    /** @test */
    function a_thread_records_each_visit()
    {
        $this->thread->visits()->reset();
        $this->assertSame(0, $this->thread->visits()->count());

        $this->thread->visits()->record();
        $this->assertEquals(1, $this->thread->visits()->count());
    }

    /** @test */
    function a_thread_may_be_locked()
    {
        $this->assertFalse($this->thread->locked);
        $this->thread->update(['locked' => true]);
        $this->assertTrue(!!$this->thread->locked);
    }

    /** @test */
    function a_threads_body_is_sanitized_automatically()
    {
        $thread = make(Thread::class, ['body' => '<script>alert("bad")</script><p>This is okay.</p>']);
        $this->assertEquals($thread->body, '<p>This is okay.</p>');
    }

    /** @test */
    function a_threads_title_is_sanitized_automatically()
    {
        $thread = make(Thread::class, ['title' => '<script>alert("bad")</script><p>This is okay.</p>']);
        $this->assertEquals($thread->title, '<p>This is okay.</p>');
    }
}
