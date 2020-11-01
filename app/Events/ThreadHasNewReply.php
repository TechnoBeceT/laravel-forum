<?php

namespace App\Events;

use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ThreadHasNewReply
{
    use Dispatchable, SerializesModels;

    public $thread;
    public $reply;

    /**
     * Create a new event instance.
     * @param Thread $thread
     * @param Reply $reply
     */
    public function __construct(Thread $thread, Reply $reply)
    {
        $this->thread = $thread;
        $this->reply = $reply;
    }
}
