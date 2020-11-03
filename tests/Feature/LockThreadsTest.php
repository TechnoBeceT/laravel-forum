<?php

namespace Tests\Feature;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class LockThreadsTest extends TestCase
{
    use DatabaseMigrations;

    /** @test */
    function non_administrators_may_not_lock_threads()
    {
        $this->withExceptionHandling();
        $this->signIn();
        $thread = create(Thread::class, ['user_id' =>  auth()->id()]);
        $this->post('locked-threads/'. $thread->slug, [
            'locked'  => true,
        ])->assertStatus(403);
        $this->assertFalse(!!$thread->fresh()->locked);
    }

    /** @test */
    function administrators_can_lock_threads()
    {
        $this->signIn(create(User::class, ['is_admin' => true]));
        $thread = create(Thread::class, ['user_id' =>  auth()->id()]);
        $this->post('locked-threads/'. $thread->slug, [
            'locked'  => true,
        ])->assertStatus(200);
        $this->assertTrue(!!$thread->fresh()->locked);
    }

    /** @test */
    function administrators_can_unlock_threads()
    {
        $this->signIn(create(User::class, ['is_admin' => true]));
        $thread = create(Thread::class, ['user_id' =>  auth()->id(), 'locked' => true]);
        $this->delete('locked-threads/'. $thread->slug)
            ->assertStatus(200);
        $this->assertFalse(!!$thread->fresh()->locked);
    }

    /** @test */
    public function once_locked_a_thread_may_not_receive_new_replies()
    {
        $this->withExceptionHandling();
        $this->signIn();
        $thread = create(Thread::class);

        $thread->update(['locked' => true]);

        $this->post($thread->path().'/replies', [
            'body'      => 'Foobar',
            'user_id'   => create(User::class)->id
        ])->assertStatus(422);
    }
}
