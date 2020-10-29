<?php


function create($class, $attributes = [], $times = null)
{
    if(is_null($times)) return $class::factory()->create($attributes);
    
    return $class::factory()->count($times)->create($attributes);
}

function make($class, $attributes = [], $times = null)
{
    if(is_null($times)) return $class::factory()->make($attributes);

    return $class::factory()->count($times)->make($attributes);
}