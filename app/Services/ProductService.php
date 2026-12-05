<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

class ProductService
{
    public function __construct(
        protected ProductRepository $repository,
        protected UserRepository $user
    ) {}

    public function getProducts(): array
    {
        return $this->repository->all();
    }

    public function getUsers(): array
    {
        return $this->user->all();
    }
}
