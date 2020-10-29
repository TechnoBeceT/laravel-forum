<?php

namespace App\Filters;

use App\Models\User;

class ThreadFilters extends Filters
{
    protected $filters = ['by', 'popular'];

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
     * Filter the query according to most popular threads
     * 
     * @param  string $username
     * @return mixed
     */
    public function popular()
    {
        return $this->builder->reorder('replies_count', 'desc');
    }
}