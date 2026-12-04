<?php

namespace App\Services;

class ProductCounter
{
    public int $count = 0;

    public function increment()
    {
        $this->count++;
    }
}
