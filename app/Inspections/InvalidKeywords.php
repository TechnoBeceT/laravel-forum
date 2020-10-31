<?php

namespace App\Inspections;


class InvalidKeywords
{
    /**
     * All unwanted keywords
     *
     * @var array
     */
    protected $keywords = [
        'yahoo customer support',
    ];

    /**
     * Detect unwanted keywords
     *
     * @param string $body
     * @throws \Exception
     */
    public function detect($body)
    {
        foreach ($this->keywords as $keyword) {
            if (stripos($body, $keyword) !== false) {
                throw new \Exception('Your reply contains spam.');
            }
        }
    }
}
