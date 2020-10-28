<?php

namespace Tests\Feature;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class CreateThreadsTest extends TestCase
{
    use DatabaseMigrations;

    /** @test */
    public function guests_may_not_create_threads()
    {
        $this->expectException('\Illuminate\Auth\AuthenticationException');
        $thread = Thread::factory()->make();
        $this->post('/threads', $thread->toArray());
    }
    
    /** @test */
    public function an_authenticated_user_can_create_new_forum_threads ()
    {
        $this->actingAs(User::factory()->create());
        
        $thread = Thread::factory()->make();
        $this->post('/threads', $thread->toArray());

        $this->get($thread->path())
            ->assertOk()
            ->assertSee($thread->title)
            ->assertSee($thread->body);
    }
}
