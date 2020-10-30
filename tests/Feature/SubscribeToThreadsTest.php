<?php

namespace Tests\Feature;

use App\Models\Thread;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class SubscribeToThreadsTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        $this->thread = Thread::factory()->create();
    }

    /** @test */
    function user_can_subscribe_to_threads()
    {
        $this->signIn();

        $this->post($this->thread->path() . '/subscriptions');

        $this->assertCount(1, $this->thread->fresh()->subscriptions);
    }

    /** @test */
    function user_can_unsubscribe_from_threads()
    {
        $this->signIn();
        
        $this->thread->subscribe();
        $this->assertCount(1, $this->thread->fresh()->subscriptions);

        $this->delete($this->thread->path() . '/subscriptions');
        $this->assertCount(0, $this->thread->fresh()->subscriptions);
    }
}
