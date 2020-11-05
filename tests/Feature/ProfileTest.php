<?php

namespace Tests\Feature;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function a_user_has_a_profile()
    {
        $user = create(User::class);

        $this->get("/profiles/{$user->username}")
            ->assertSee($user->username);
    }

    /** @test */
    function profiles_display_all_threads_created_by_the_associated_user()
    {
        $this->signIn($user = create(User::class));

        $thread = create(Thread::class, ['user_id' => $user->id]);

        $this->get("/profiles/{$user->username}")
            ->assertSee($thread->title)
            ->assertSee($thread->body);
    }
}
