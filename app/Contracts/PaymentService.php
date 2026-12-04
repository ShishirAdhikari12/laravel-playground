<?php

namespace App\Contracts;

interface PaymentService
{
    public function pay(float $amount): string;
}
