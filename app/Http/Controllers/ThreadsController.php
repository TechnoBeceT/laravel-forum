<?php

namespace App\Http\Controllers;

use App\Filters\ThreadFilters;
use App\Http\Requests\StoreThreadRequest;
use App\Inspections\Spam;
use App\Models\Channel;
use App\Models\Thread;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ThreadsController extends Controller
{
    /**
     * ThreadsController constructor.
     *
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }


    /**
     * Display a listing of the resource.
     *
     * @param Channel $channel
     * @param ThreadFilters $filters
     * @return \Illuminate\Contracts\View\View|\Illuminate\Database\Eloquent\Collection
     */
    public function index(Channel $channel, ThreadFilters $filters)
    {
        $threads = $this->getThreads($filters, $channel);

        if (request()->wantsJson()) return $threads;

        return view('threads.index', compact('threads'));
    }

    /**
     * Get threads with specified filters
     *
     * @param $filters
     * @param $channel
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getThreads($filters, $channel)
    {
        $threads = Thread::latest()->filter($filters);

        if ($channel->exists) {
            $threads->where('channel_id', $channel->id);
        }

        return $threads = $threads->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application
     */
    public function create()
    {
        return view('threads.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreThreadRequest $request
     * @return Application|\Illuminate\Http\RedirectResponse
     * @throws AuthorizationException
     */
    public function store(StoreThreadRequest $request)
    {
        $this->validateThread();
        $thread = Thread::create([
            'user_id' => auth()->id(),
            'channel_id' => request('channel_id'),
            'title' => request('title'),
            'body' => request('body'),
        ]);

        return redirect($thread->path())
            ->with('flash', __('Your thread has been published.'));
    }

    /**
     * Validate reply action before to save
     *
     * @param Thread|null $thread
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    protected function validateThread($thread = null)
    {
        if ($thread) $this->authorize('update', $thread);
        resolve(Spam::class)->detect(request('body'));
    }

    /**
     * Display the specified resource.
     *
     * @param Channel $channel
     * @param Thread $thread
     * @return \Illuminate\Contracts\View\View
     */
    public function show(Channel $channel, Thread $thread)
    {
        if (auth()->check()) {
            auth()->user()->read($thread);
        }
        return view('threads.show', compact('thread'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Thread $thread
     * @return Response
     */
    public function edit(Thread $thread)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Thread $thread
     * @return Response
     */
    public function update(Request $request, Thread $thread)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Channel $channel
     * @param Thread $thread
     * @return \Illuminate\Http\RedirectResponse
     * @throws AuthorizationException
     */
    public function destroy(Channel $channel, Thread $thread)
    {
        $this->validateThread($thread);
        $thread->delete();

        return redirect('/threads');
    }

}
