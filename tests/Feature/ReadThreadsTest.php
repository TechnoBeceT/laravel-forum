<?php

namespace Tests\Feature;

use App\Models\Reply;
use App\Models\Thread;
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
    public function a_user_can_view_all_threads()
    {
        $response = $this->get('/threads');
        $response->assertOk()->assertSee($this->thread->title);
    }

    /** @test */    
    public function a_user_can_read_single_thread()
    {
        $response = $this->get('/threads/' . $this->thread->id);
        $response->assertOk()->assertSee($this->thread->title);
    }

    /** @test */    
    public function a_user_can_read_replies_that_are_associated_with_a_thread()
    {
        $reply = Reply::factory()->create(['thread_id' => $this->thread->id]);

        $this->get('/threads/' . $this->thread->id)
            ->assertOk()
            ->assertSee($reply->body);
    }
}
