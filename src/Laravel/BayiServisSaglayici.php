<?php
/*
 * Verisunucu Bayi Entegrasyon Kiti · https://verisunucu.net · https://verisunucu.net/bayi-programi
 * Copyright (c) 2026 CEAjans — Çetin Kurt · https://cea.net.tr · https://ceajans.com · +90 541 139 32 97
 * Kaynak kodu: https://github.com/ceajans
 * MIT Lisansı ile açık kaynak (LICENSE dosyası ya da https://opensource.org/licenses/MIT).
 */

namespace Verisunucu\Bayi\Laravel;

use Illuminate\Support\ServiceProvider;
use Verisunucu\Bayi\Istemci;

/**
 * Laravel 8–12 servis sağlayıcısı (paket keşfiyle kendiliğinden yüklenir). BETA.
 * .env: VS_BAYI_ANAHTAR=vsb_...   Kullanım: app(Istemci::class)->bakiye() ya da VerisunucuBayi::bakiye()
 */
class BayiServisSaglayici extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/verisunucu-bayi.php', 'verisunucu-bayi');
        $this->app->singleton(Istemci::class, function ($app) {
            $ayar = (array) $app['config']->get('verisunucu-bayi', []);
            $anahtar = (string) ($ayar['anahtar'] ?? '');
            if ($anahtar === '') {
                throw new \RuntimeException('VS_BAYI_ANAHTAR tanımlı değil: .env dosyanıza Bayi Paneli > API & Erişim\'deki anahtarı ekleyin.');
            }
            $secenek = ['zaman_asimi' => (int) ($ayar['zaman_asimi'] ?? 60), 'deneme' => (int) ($ayar['deneme'] ?? 2)];
            if (!empty($ayar['adres'])) {
                $secenek['adres'] = (string) $ayar['adres'];
            }
            return new Istemci($anahtar, $secenek);
        });
        $this->app->alias(Istemci::class, 'verisunucu.bayi');
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__ . '/../../config/verisunucu-bayi.php' => $this->app->configPath('verisunucu-bayi.php')], 'verisunucu-bayi-config');
            $this->commands([BayiTestKomutu::class]);
        }
    }

    public function provides()
    {
        return [Istemci::class, 'verisunucu.bayi'];
    }
}
