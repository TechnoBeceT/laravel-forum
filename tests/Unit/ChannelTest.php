<?php

namespace Tests\Unit;

use App\Models\Channel;
use App\Models\Thread;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ChannelTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        $this->channel = create(Channel::class);
    }

    /** @test */
    function a_channel_has_threads()
    {
        $thread = create(Thread::class, ['channel_id' => $this->channel->id]);
        
        $this->assertTrue($this->channel->threads->contains($thread));
    }
}
