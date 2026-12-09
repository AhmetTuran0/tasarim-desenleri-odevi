<?php
namespace App\Strategies;

class BankTransferPayment implements PaymentStrategyInterface {
    public function pay(float $amount): string {
        return "Havale/EFT ile {$amount} TL ödeme kaydı alındı.";
    }
}
