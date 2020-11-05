<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Trending;
use Illuminate\Http\Request;

class SearchController extends Controller
{

    public function show(Trending $trending)
    {
        $search = \request('q');
        $results = Thread::search($search)->paginate();

        if(\request()->expectsJson()){
            return $results;
        }

        return view('threads.index', [
            'threads' => $results,
            'trending' => $trending->get()
        ]);
    }
}
