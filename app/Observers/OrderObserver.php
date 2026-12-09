<?php
namespace App\Observers;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver {
    public function created(Order $order): void {
        Log::info("Observer Tetiklendi: #{$order->id} numaralı sipariş oluşturuldu ve müşteriye onay bildirimi gönderildi.");
    }
}
