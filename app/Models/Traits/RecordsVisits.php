<?php


namespace App\Models\Traits;


use Illuminate\Support\Facades\Redis;

trait RecordsVisits
{
    public function recordVisit()
    {
        Redis::incr($this->visitsCacheKey());

        return $this;
    }

    protected function visitsCacheKey()
    {
        return (new \ReflectionClass($this))->getShortName() . ".{$this->id}.visits";
    }

    public function visits()
    {
        return Redis::get($this->visitsCacheKey()) ?? 0;
    }

    public function resetVisits()
    {
        Redis::del($this->visitsCacheKey());

        return $this->visitsCacheKey();
    }
}
