<?php

namespace App\Filters;

use App\Models\User;

class ThreadFilters extends Filters
{
    protected $filters = ['by', 'popular', 'unanswered'];

    /**
     * Filter the query by given username
     * 
     * @param  string $username
     * @return mixed
     */
    public function by($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        return $this->builder->where('user_id', $user->id);
    }

    /**
     * Filter the query according to most popular threads.
     * 
     * @param  string $username
     * @return mixed
     */
    public function popular()
    {
        return $this->builder->reorder('replies_count', 'desc');
    }

    /**
     * Filter the query according to unanswered threads.
     * 
     * @param  string $username
     * @return mixed
     */
    public function unanswered()
    {
        return $this->builder->where('replies_count', 0);
    }
}