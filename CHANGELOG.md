# Sürüm notları — Laravel Paketi

## 0.9.2 — 2026-12-15
- `siparis()`: `musteri_ad`, `musteri_iletisim`, `sifre_goster`; verilirse yanıtta müşteriye gönderilecek `musteri_sayfasi` bağlantısı döner.
- Sipariş ve hizmet yanıtlarında `kurulum_durumu`: `onay_bekliyor`, `kuruluyor`, `kuruldu`, `gecikti`, `elle_kurulum`, `reddedildi`, `iptal`.

## 0.9.1 — 2026-12-12
- `VerisunucuBayi::vmDurum()` ve `VerisunucuBayi::olaylar()`.
- `WebhookImzasi` ara katmanı; `webhook_gizli` ve `webhook_tolerans` ayarları.
- Composer paket adı `ceajans/verisunucu-bayi-laravel`; PHP SDK paketinin yerine geçer (`replace`).

## 0.9.0 — 2026-12-11
- İlk beta: servis sağlayıcı, facade, ayar dosyası, test komutu.
