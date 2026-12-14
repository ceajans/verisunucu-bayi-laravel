<?php
/*
 * Verisunucu Bayi Entegrasyon Kiti · https://verisunucu.net · https://verisunucu.net/bayi-programi
 * Copyright (c) 2026 CEAjans — Çetin Kurt · https://cea.net.tr · https://ceajans.com · +90 541 139 32 97
 * Kaynak kodu: https://github.com/ceajans
 * MIT Lisansı ile açık kaynak (LICENSE dosyası ya da https://opensource.org/licenses/MIT).
 */

namespace Verisunucu\Bayi\Laravel;

use Illuminate\Console\Command;
use Verisunucu\Bayi\ApiHatasi;
use Verisunucu\Bayi\Istemci;

/** php artisan verisunucu-bayi:test  — bağlantıyı ve bakiyeyi denetler (sipariş açmaz) */
class BayiTestKomutu extends Command
{
    protected $signature = 'verisunucu-bayi:test';

    protected $description = 'Verisunucu Bayi API bağlantısını ve bakiyeyi denetler';

    public function handle()
    {
        try {
            $r = $this->laravel->make(Istemci::class)->bakiye();
        } catch (ApiHatasi $e) {
            $this->error('Bağlantı başarısız (' . ($e->getHataKodu() ?: 'hata') . '): ' . $e->getMessage());
            return 1;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return 1;
        }
        $this->info('Bağlantı tamam.');
        $this->line('Bakiye: ' . $r['bakiye'] . ' ' . $r['para_birimi'] . ' · Seviye: ' . $r['seviye'] . ' (%' . $r['indirim_yuzde'] . ')');
        if (empty($r['araclar_acik'])) {
            $this->warn('Bayi araçları kapalı: sipariş için bakiye yükleyin.');
        }
        return 0;
    }
}
