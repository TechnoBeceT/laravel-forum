<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Thread;
use App\Models\Notification;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class NotificationsTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        $this->signIn();
        $this->thread = create(Thread::class);
    }

    /** @test */
    function a_notification_is_prepared_when_a_subscribed_thread_receives_a_new_reply_that_is_not_by_the_curren_user()
    {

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
        create(Notification::class);
        
        $this->assertCount(1, $this->getJson('profiles/' . auth()->user()->username . '/notifications')->json());
    }

    /** @test */
    function a_user_can_mark_a_notification_as_read()
    {
        create(Notification::class);

        tap(auth()->user(), function ($user) {
            $this->assertCount(1, $user->unreadNotifications);

            $this->delete("profiles/{$user->username}/notifications/" . $user->unreadNotifications->first()->id);

            $this->assertCount(0, $user->fresh()->unreadNotifications);
        });
    }
}
