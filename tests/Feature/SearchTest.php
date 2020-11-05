<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function a_user_can_search_threads()
    {
        config(['scout.driver' => 'tntsearch']);
        $search = 'foobar';
        create(Thread::class, [], 2);
        create(Thread::class, ['body' => "A thread with {$search}"],2);

        $response = $this->getJson("/threads/search?q={$search}")->json();
        $this->assertCount(2, $response['data']);
        Thread::latest()->take(5)->unsearchable();
    }

}
