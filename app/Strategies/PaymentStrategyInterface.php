<?php
namespace App\Strategies;

interface PaymentStrategyInterface {
    public function pay(float $amount): string;
}
