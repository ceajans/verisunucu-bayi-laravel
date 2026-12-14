<?php
/*
 * Verisunucu Bayi Entegrasyon Kiti · https://verisunucu.net · https://verisunucu.net/bayi-programi
 * Copyright (c) 2026 CEAjans — Çetin Kurt · https://cea.net.tr · https://ceajans.com · +90 541 139 32 97
 * Kaynak kodu: https://github.com/ceajans
 * MIT Lisansı ile açık kaynak (LICENSE dosyası ya da https://opensource.org/licenses/MIT).
 */

// Verisunucu Bayi API ayarları. Anahtarı buraya değil .env dosyasına yazın (sürüm denetimine girmesin).
return [
    // Bayi Paneli > API & Erişim'de oluşturulan anahtar (vsb_...)
    'anahtar' => env('VS_BAYI_ANAHTAR', ''),

    // İstek zaman aşımı (saniye)
    'zaman_asimi' => (int) env('VS_BAYI_ZAMAN_ASIMI', 60),

    // Geçici hatada (bağlantı, 429, 502-504) yeniden deneme sayısı; yalnız okuma eylemleri ve istek_no'lu sipariş
    'deneme' => (int) env('VS_BAYI_DENEME', 2),

    // Webhook imza anahtarı (whsec_...): Bayi Paneli > Webhook & Olaylar. WebhookImzasi ara katmanı bununla doğrular.
    'webhook_gizli' => env('VS_BAYI_WEBHOOK_GIZLI', ''),

    // İmzadaki zaman damgası için kabul edilen en büyük fark (saniye); daha eski istekler reddedilir
    'webhook_tolerans' => (int) env('VS_BAYI_WEBHOOK_TOLERANS', 300),
];
