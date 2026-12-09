<?php
namespace App\Strategies;

class CreditCardPayment implements PaymentStrategyInterface {
    public function pay(float $amount): string {
        return "Kredi kartı ile {$amount} TL ödeme tahsil edildi.";
    }
}
