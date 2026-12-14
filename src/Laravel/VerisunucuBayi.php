<?php
/*
 * Verisunucu Bayi Entegrasyon Kiti · https://verisunucu.net · https://verisunucu.net/bayi-programi
 * Copyright (c) 2026 CEAjans — Çetin Kurt · https://cea.net.tr · https://ceajans.com · +90 541 139 32 97
 * Kaynak kodu: https://github.com/ceajans
 * MIT Lisansı ile açık kaynak (LICENSE dosyası ya da https://opensource.org/licenses/MIT).
 */

namespace Verisunucu\Bayi\Laravel;

use Illuminate\Support\Facades\Facade;
use Verisunucu\Bayi\Istemci;

/**
 * Cephe (facade): VerisunucuBayi::bakiye(), VerisunucuBayi::siparis(12, 'monthly', ['alan_adi' => 'musteri.com'])
 *
 * @method static array bakiye()
 * @method static array urunler()
 * @method static array secenekler(int $pid)
 * @method static array hizmetler()
 * @method static array hizmet(int $hizmetId)
 * @method static array siparis(int $pid, string $dongu = 'monthly', array $ek = [])
 * @method static array askiyaAl(int $hizmetId, string $neden = '')
 * @method static array askidanCikar(int $hizmetId)
 * @method static array iptal(int $hizmetId, string $neden = '')
 * @method static string panelGiris(int $hizmetId)
 * @method static array vm(int $hizmetId, string $islem)
 * @method static array vmDurum(int $hizmetId)
 * @method static array olaylar(int $sonra = 0, int $limit = 50)
 */
class VerisunucuBayi extends Facade
{
    protected static function getFacadeAccessor()
    {
        return Istemci::class;
    }
}
