<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplyRequest;
use App\Inspections\Spam;
use App\Models\Channel;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\Request;

class RepliesController extends Controller
{
    /**
     * RepliesController constructor.
     *
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index');
    }

    /**
     * Display a listing of the resource.
     *
     * @param Channel $channel
     * @param Thread $thread
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function index(Channel $channel, Thread $thread)
    {
        return $thread->replies()->paginate(20);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreReplyRequest $request
     * @param Channel $channel
     * @param Thread $thread
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Http\Response
     */
    public function store(StoreReplyRequest $request, Channel $channel, Thread $thread)
    {
        try {
            $this->validateReply();
            $reply = $thread->addReply([
                'body' => $request->body,
                'user_id' => auth()->id(),
            ]);
        }catch (\Exception $e) {
            return response('Sorry, your reply could not be saved at this time.', 422);
        }

        return $reply->load('owner');
    }

    /**
     * Validate reply action before to save
     *
     * @param Reply|null $reply
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    protected function validateReply($reply = null)
    {
        if ($reply) $this->authorize('update', $reply);
        resolve(Spam::class)->detect(request('body'));
    }

    /**
     * Display the specified resource.
     *
     * @param Reply $reply
     * @return \Illuminate\Http\Response
     */
    public function show(Reply $reply)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Reply $reply
     * @return \Illuminate\Http\Response
     */
    public function edit(Reply $reply)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Reply $reply
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reply $reply)
    {
        try {
            $this->validateReply($reply);
            $reply->update(request(['body']));
        }catch (\Exception $e) {
            return response('Sorry, your reply could not be saved at this time.', 422);
        }

        return response(['status' => 'Reply updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Reply $reply
     * @return \Illuminate\Http\Response
     * @throws \Exception
     */
    public function destroy(Reply $reply)
    {
        $this->validateReply($reply);
        $reply->delete();

        return response(['status' => 'Reply deleted'], 302);
    }
}
