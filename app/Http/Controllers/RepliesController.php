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
        if (\Gate::denies('create', new Reply)) {
            return response('You are posting too frequently. Please take a break. :)', 422);
        }

        try {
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
     * @param StoreReplyRequest $request
     * @param Reply $reply
     * @return \Illuminate\Http\Response
     */
    public function update(StoreReplyRequest $request, Reply $reply)
    {
        try {
            $this->authorize('update', $reply);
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
        $this->authorize('update', $reply);
        $reply->delete();

        return response(['status' => 'Reply deleted'], 302);
    }
}
