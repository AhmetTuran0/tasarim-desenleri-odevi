# Tasarım Desenleri (Design Patterns) - Laravel Uygulaması
Bu projede **Strategy**, **Repository** ve **Observer** tasarım desenleri uygulanmıştır.

## Kurulum ve Çalıştırma
1. `composer install`
2. `cp .env.example .env && php artisan key:generate`
3. `php artisan migrate`
4. `php artisan serve`

## Test Adresleri
- Desenli Çözüm: `/desenli-siparis?odeme=kredi_karti&tutar=500`
- Desensiz Çözüm: `/desensiz-siparis?odeme=havale&tutar=300`
