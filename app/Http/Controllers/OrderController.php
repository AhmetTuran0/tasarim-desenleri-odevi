<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Repositories\EloquentOrderRepository;
use App\Strategies\BankTransferPayment;
use App\Strategies\CreditCardPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        return view('siparis');
    }

    public function storeWithPattern(Request $request)
    {
        $method = $request->query('odeme', 'kredi_karti');
        $amount = (float) $request->query('tutar', 500);

        $strategy = match ($method) {
            'havale' => new BankTransferPayment(),
            default => new CreditCardPayment(),
        };

        $paymentResult = $strategy->pay($amount);

        $repository = new EloquentOrderRepository();
        $order = $repository->create([
            'payment_method' => $method,
            'amount' => $amount,
        ]);

        return view('siparis', [
            'sonuc' => [
                'desenli' => true,
                'baslik' => 'Sipariş Başarılı (Strategy + Repository + Observer Kullanıldı)',
                'odeme_mesaji' => $paymentResult,
                'siparis' => $order,
                'aciklama' => 'Ödeme Strategy arayüzüyle çözüldü, kayıt Repository üzerinden yapıldı ve OrderObserver otomatik bildirim logu oluşturdu.'
            ]
        ]);
    }

    public function storeWithoutPattern(Request $request)
    {
        $method = $request->query('odeme', 'havale');
        $amount = (float) $request->query('tutar', 300);

        if ($method === 'kredi_karti') {
            $paymentResult = "Kredi kartı ile {$amount} TL ödeme tahsil edildi.";
        } elseif ($method === 'havale') {
            $paymentResult = "Havale/EFT ile {$amount} TL ödeme kaydı alındı.";
        } else {
            $paymentResult = "Geçersiz ödeme yöntemi.";
        }

        $order = Order::create([
            'payment_method' => $method,
            'amount' => $amount,
        ]);

        Log::info("Manuel Log: #{$order->id} numaralı sipariş desen kullanılmadan oluşturuldu.");

        return view('siparis', [
            'sonuc' => [
                'desenli' => false,
                'baslik' => 'Sipariş Başarılı (Design Pattern Kullanılmadı - Klasik If-Else)',
                'odeme_mesaji' => $paymentResult,
                'siparis' => $order,
                'aciklama' => 'Tüm ödeme koşulları ve veritabanı işlemleri doğrudan Controller içinde if-else bloklarıyla yazıldı.'
            ]
        ]);
    }
}
