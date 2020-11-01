<?php


namespace App;


use Illuminate\Support\Facades\Redis;

class Visits
{
    protected $relation;

    public function __construct($relation)
    {
        $this->relation = $relation;
    }

    public function reset()
    {
        Redis::del($this->cacheKey());

        return $this->relation;
    }

    public function count()
    {
        return Redis::get($this->cacheKey()) ?? 0;
    }

    public function record()
    {
        Redis::incr($this->cacheKey());

        return $this->relation;
    }

    protected function cacheKey()
    {
        return (new \ReflectionClass($this->relation))->getShortName() . ".{$this->relation->id}.visits";
    }

}
