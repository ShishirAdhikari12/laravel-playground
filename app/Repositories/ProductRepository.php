<?php

namespace App\Repositories;

class ProductRepository
{
    public function all(): array
    {
        return [
            ['id' => 1, 'name' => 'Laptop'],
            ['id' => 2, 'name' => 'Mouse'],
            ['id' => 3, 'name' => 'Keyboard'],
        ];
    }
}
