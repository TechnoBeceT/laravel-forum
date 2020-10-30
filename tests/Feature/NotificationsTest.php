<?php

namespace Tests\Feature;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use DatabaseMigrations;

    /** @test */
    function a_notification_is_prepared_when_a_subscribed_thread_receives_a_new_reply_that_is_not_by_the_curren_user()
    {
        $this->signIn();

        $thread = create(Thread::class)->subscribe();

        $this->assertCount(0, auth()->user()->notifications);

        $thread->addReply([
            'user_id'   => auth()->id(),
            'body'      => 'Some reply here'
        ]);
        $this->assertCount(0, auth()->user()->notifications);

        $thread->addReply([
            'user_id'   => create(User::class)->id,
            'body'      => 'Some reply here'
        ]);
        $this->assertCount(1, auth()->user()->fresh()->notifications);
    }

    /** @test */
    function a_user_can_fetch_their_unread_notifications()
    {
        $this->signIn();
        $user = auth()->user();

        $thread = create(Thread::class)->subscribe();

        $thread->addReply([
            'user_id'   => create(User::class)->id,
            'body'      => 'Some reply here'
        ]);

        $response = $this->getJson("profiles/{$user->username}/notifications")->json();

        $this->assertCount(1, $response);
    }

    /** @test */
    function a_user_can_mark_a_notification_as_read()
    {
        $this->signIn();
        $user = auth()->user();

        $thread = create(Thread::class)->subscribe();

        $thread->addReply([
            'user_id'   => create(User::class)->id,
            'body'      => 'Some reply here'
        ]);

        $notification = $user->unreadNotifications->first()->id;

        $this->delete("profiles/{$user->username}/notifications/{$notification}");

        $this->assertCount(0, $user->fresh()->unreadNotifications);
    }
}
