# Verisunucu Bayi — Laravel Paketi

[![Lisans: MIT](https://img.shields.io/badge/lisans-MIT-1d4ed8)](LICENSE)
![Sürüm 0.9.2](https://img.shields.io/badge/s%C3%BCr%C3%BCm-0.9.2-334155)
![Durum: Beta](https://img.shields.io/badge/durum-beta-f59e0b)
![Laravel 8–12](https://img.shields.io/badge/Laravel-8%E2%80%9312-ff2d20)
![PHP 7.3+](https://img.shields.io/badge/PHP-7.3%2B-334155)

**Laravel uygulamanızdan [Verisunucu.net](https://verisunucu.net) ürünlerini satın ve yönetin.** Servis sağlayıcı, `VerisunucuBayi` facade'ı,
`.env` ayarları, `php artisan verisunucu-bayi:test` bağlantı testi ve webhook imzasını doğrulayan `WebhookImzasi` ara katmanı.
[Oyun sunucusu](https://verisunucu.net/oyun-sunucusu), [VDS](https://verisunucu.net/vds-satin-al),
[lifetime](https://verisunucu.net/lifetime-oyunserver), [fiziksel sunucu](https://verisunucu.net/fiziksel-sunucu-kiralama) ve
[hosting](https://verisunucu.net/hosting) siparişleri bayi bakiyenizden ödenir; kuyruk işlerinde `istek_no` ile çift sipariş oluşmaz.

Geliştirici: **[CEAjans](https://cea.net.tr)** — Çetin Kurt · [Verisunucu Bayi Programı](https://verisunucu.net/bayi-programi) üyeleri için ·
İçindeki istemci: [verisunucu-bayi-php](https://github.com/ceajans/verisunucu-bayi-php)

<details>
<summary><b>English</b></summary>

Laravel 8–12 package for the [Verisunucu.net](https://verisunucu.net) reseller API: auto-discovered service provider, `VerisunucuBayi` facade,
config via `.env`, an artisan connection test and a `WebhookImzasi` middleware that verifies signed webhooks. Bundles the PHP SDK.
Developed by [CEAjans](https://cea.net.tr). MIT licensed.
</details>

## Kurulum
1. Paketi kurun. GitHub'dan:
   ```bash
   composer config repositories.verisunucu-bayi-laravel vcs https://github.com/ceajans/verisunucu-bayi-laravel
   composer require "ceajans/verisunucu-bayi-laravel:^0.9@beta"
   ```
   Ya da Bayi Paneli'nden indirdiğiniz zip'i `paketler/verisunucu-bayi-laravel` klasörüne açıp:
   ```bash
   composer config repositories.verisunucu-bayi path paketler/verisunucu-bayi-laravel
   composer require "ceajans/verisunucu-bayi-laravel:^0.9@beta"
   ```
   Paket kendiliğinden tanınır (package discovery).
2. `.env` dosyanıza anahtarı ekleyin (Bayi Paneli > API & Erişim):
   ```
   VS_BAYI_ANAHTAR=vsb_...
   ```
3. Bağlantıyı deneyin (sipariş açmaz):
   ```bash
   php artisan verisunucu-bayi:test
   ```
4. İsterseniz ayar dosyasını yayımlayın: `php artisan vendor:publish --tag=verisunucu-bayi-config`

## Kullanım
```php
use Verisunucu\Bayi\Laravel\VerisunucuBayi;
use Verisunucu\Bayi\ApiHatasi;

$bakiye = VerisunucuBayi::bakiye();

try {
    $s = VerisunucuBayi::siparis(12, 'monthly', [
        'alan_adi' => $siparis->alan_adi,
        'istek_no' => 'laravel-' . $siparis->id,   // aynı numarayla tekrar gelirse ikinci sipariş açılmaz
    ]);
    $siparis->update(['verisunucu_hizmet_id' => $s['hizmet_id']]);
} catch (ApiHatasi $e) {
    report($e);   // mesajda anahtar yoktur
}
```

Bağımlılık enjeksiyonuyla: `public function __construct(\Verisunucu\Bayi\Istemci $bayi)`.

**Kuyrukta çalıştırın:** sipariş isteği birkaç saniye sürebilir; web isteği içinde değil bir kuyruk işinde (job) çağırın.
Job yeniden denenirse aynı `istek_no` ile gittiği için çift sipariş oluşmaz.

## Webhook
Bayi Paneli > **Webhook & Olaylar**'da adresinizi tanımlayın ve imza anahtarını `.env`'e yazın:
```
VS_BAYI_WEBHOOK_GIZLI=whsec_...
```
Rota:
```php
use Verisunucu\Bayi\Laravel\WebhookImzasi;

Route::post('/verisunucu/webhook', function (\Illuminate\Http\Request $request) {
    $olay = $request->attributes->get('verisunucu_olay');   // imzası doğrulanmış olay
    \App\Jobs\VerisunucuOlayi::dispatch($olay);           // işi kuyruğa atın, hemen 200 dönün
    return response()->noContent();
})->middleware(WebhookImzasi::class);
```
Rotayı CSRF denetiminin dışında tutun:
- Laravel 11–12: `bootstrap/app.php` içinde `$middleware->validateCsrfTokens(except: ['verisunucu/webhook']);`
- Laravel 8–10: `app/Http/Middleware/VerifyCsrfToken.php` içindeki `$except` dizisine `'verisunucu/webhook'` ekleyin.
Aynı olay yeniden gönderilebilir; `$olay['id']` ile tekrarları ayıklayın. Webhook yerine zamanlanmış görevle `VerisunucuBayi::olaylar($son)` da çağırabilirsiniz.

## Güvenlik
- Anahtar yalnız `.env`'de; `config/verisunucu-bayi.php`'ye ya da koda yazmayın.
- Bayi Paneli'nde **IP izin listesi**ne sunucunuzun IP'sini ekleyin.
- Yalnız HTTPS, sertifika doğrulaması açık; anahtar günlüklere ve hata mesajlarına yazılmaz.

Metotlar, hata kodları ve yeniden deneme kuralları PHP SDK ile aynıdır: Bayi Paneli > Entegrasyon > API Belgeleri.

---

## Verisunucu Bayi Entegrasyon Kiti

Kit beş ayrı depodan oluşur; ihtiyacınız olanı kurun:

| Depo | Ne için | Sürüm |
|---|---|---|
| [verisunucu-bayi-entegrasyon](https://github.com/ceajans/verisunucu-bayi-entegrasyon) | Başlangıç noktası: API belgeleri, webhook, uptime izleme | — |
| [verisunucu-bayi-whmcs](https://github.com/ceajans/verisunucu-bayi-whmcs) | WHMCS sunucu modülü | 1.4.0 |
| [verisunucu-bayi-wisecp](https://github.com/ceajans/verisunucu-bayi-wisecp) | WiseCP 3.x / 5.0 sunucu modülü | 0.9.1 |
| [verisunucu-bayi-php](https://github.com/ceajans/verisunucu-bayi-php) | Bağımlılıksız PHP SDK | 0.9.2 |
| [verisunucu-bayi-laravel](https://github.com/ceajans/verisunucu-bayi-laravel) | Laravel 8–12 paketi | 0.9.2 |

## Verisunucu.net hakkında

[Verisunucu.net](https://verisunucu.net); [oyun sunucusu](https://verisunucu.net/oyun-sunucusu),
[Minecraft sunucu kiralama](https://verisunucu.net/minecraft-sunucu-kirala), [VDS sunucu](https://verisunucu.net/vds-satin-al),
[lifetime oyun sunucusu](https://verisunucu.net/lifetime-oyunserver), [lifetime VPS](https://verisunucu.net/lifetime-vps),
[lifetime hosting](https://verisunucu.net/lifetime-hosting), [fiziksel sunucu kiralama](https://verisunucu.net/fiziksel-sunucu-kiralama),
[web hosting](https://verisunucu.net/hosting) ve [reseller hosting](https://verisunucu.net/reseller-hosting-satin-al) hizmetleri sunan bir
altyapı sağlayıcısıdır. Bu kit, [Verisunucu Bayi Programı](https://verisunucu.net/bayi-programi) üyelerinin (Standart, Premium, Gold, Extreme,
Diamond) bu ürünleri kendi markalarıyla, kendi sitelerinden ve panellerinden satabilmesi için hazırlandı.

- Bayi olmak: [verisunucu.net/bayi-programi](https://verisunucu.net/bayi-programi)
- Bayi Paneli: [musteri.verisunucu.net/bayi](https://musteri.verisunucu.net/bayi/)
- Kurumsal: [verisunucu.net/hakkimizda](https://verisunucu.net/hakkimizda)

## Geliştirici

**[CEA — CEAjans](https://cea.net.tr)** · Çetin Kurt

Kurumsal web sitesi, e-ticaret altyapısı, özel yazılım, sosyal medya ve SEO hizmetleri veren dijital çözüm ajansı.
Bu kit CEAjans tarafından geliştirilir ve açık kaynak olarak bakımı yapılır.

| | |
|---|---|
| Web | [cea.net.tr](https://cea.net.tr) · [ceajans.com](https://ceajans.com) |
| GitHub | [github.com/ceajans](https://github.com/ceajans) |
| Telefon / WhatsApp | +90 541 139 32 97 |

Özel entegrasyon, kurulum desteği ya da size özel modül için [CEAjans](https://cea.net.tr) ile iletişime geçin.
Bayilik, bakiye ve hizmet sorunları için [Bayi Paneli](https://musteri.verisunucu.net/bayi/) > Destek Talepleri'ni kullanın.

## Lisans

[MIT](LICENSE) © 2026 [CEAjans](https://cea.net.tr) — Çetin Kurt. Kodu kullanabilir, değiştirebilir ve dağıtabilirsiniz; telif ve lisans
metnini korumanız yeterlidir. "Verisunucu" adı ve logosu [Verisunucu.net](https://verisunucu.net)'e aittir.
