<?php

namespace App\Services;

use App\Contracts\PaymentService;

class EsewaPaymentService implements PaymentService
{
    public function pay(float $amount): string
    {
        return "Paid Rs. {$amount} using eSewa";
    }
}
