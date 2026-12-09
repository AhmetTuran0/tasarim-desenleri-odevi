<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Tasarım Desenleri - Sipariş Uygulaması</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f3f4f6; color: #1f2937; padding: 40px 20px; }
        .container { max-width: 720px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        h1 { font-size: 22px; margin-top: 0; color: #111827; border-bottom: 2px solid #e5e7eb; padding-bottom: 12px; }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; margin-right: 6px; }
        .form-group { margin: 18px 0; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        select, input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; box-sizing: border-box; }
        .btn-group { display: flex; gap: 12px; margin-top: 20px; }
        button { flex: 1; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; }
        .btn-pattern { background: #2563eb; color: white; }
        .btn-pattern:hover { background: #1d4ed8; }
        .btn-raw { background: #4b5563; color: white; }
        .btn-raw:hover { background: #374151; }
        .result-box { margin-top: 25px; padding: 18px; border-radius: 8px; background: #f0fdf4; border: 1px solid #bbf7d0; }
        .result-box.raw { background: #fefce8; border-color: #fde047; }
        .result-box h3 { margin: 0 0 10px 0; font-size: 16px; }
        .info-row { font-size: 14px; margin: 6px 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Laravel Tasarım Desenleri (Design Patterns) Uygulaması</h1>
    <div>
        <span class="badge">Strategy Pattern</span>
        <span class="badge">Repository Pattern</span>
        <span class="badge">Observer Pattern</span>
    </div>

    <form method="GET">
        <div class="form-group">
            <label>Ödeme Yöntemi Seçiniz (Strategy Pattern)</label>
            <select name="odeme">
                <option value="kredi_karti" {{ request('odeme') == 'kredi_karti' ? 'selected' : '' }}>Kredi Kartı</option>
                <option value="havale" {{ request('odeme') == 'havale' ? 'selected' : '' }}>Havale / EFT</option>
            </select>
        </div>
        <div class="form-group">
            <label>Sipariş Tutarı (TL)</label>
            <input type="number" name="tutar" value="{{ request('tutar', 500) }}" required>
        </div>
        <div class="btn-group">
            <button type="submit" formaction="/desenli-siparis" class="btn-pattern">Design Pattern ile Sipariş Oluştur</button>
            <button type="submit" formaction="/desensiz-siparis" class="btn-raw">Desen Kullanmadan Oluştur (If-Else)</button>
        </div>
    </form>

    @if(isset($sonuc))
        <div class="result-box {{ $sonuc['desenli'] ? '' : 'raw' }}">
            <h3>{{ $sonuc['baslik'] }}</h3>
            <div class="info-row"><strong>Ödeme Sonucu:</strong> {{ $sonuc['odeme_mesaji'] }}</div>
            <div class="info-row"><strong>Veritabanı Kayıt No:</strong> #{{ $sonuc['siparis']->id }} ({{ $sonuc['siparis']->amount }} TL - {{ $sonuc['siparis']->payment_method }})</div>
            <div class="info-row"><strong>Kullanılan Yapı:</strong> {{ $sonuc['aciklama'] }}</div>
        </div>
    @endif
</div>
</body>
</html>
