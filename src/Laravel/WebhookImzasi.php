<?php
/*
 * Verisunucu Bayi Entegrasyon Kiti · https://verisunucu.net · https://verisunucu.net/bayi-programi
 * Copyright (c) 2026 CEAjans — Çetin Kurt · https://cea.net.tr · https://ceajans.com · +90 541 139 32 97
 * Kaynak kodu: https://github.com/ceajans
 * MIT Lisansı ile açık kaynak (LICENSE dosyası ya da https://opensource.org/licenses/MIT).
 */

namespace Verisunucu\Bayi\Laravel;

use Closure;
use Illuminate\Http\Request;
use Verisunucu\Bayi\Webhook;

/**
 * Verisunucu webhook rotası için ara katman (0.9.1, BETA). İmza geçersizse 400 döner; geçerliyse
 * çözülmüş olay $request->attributes->get('verisunucu_olay') ile alınır.
 *
 *   Route::post('/verisunucu/webhook', WebhookDenetleyici::class)
 *       ->middleware(\Verisunucu\Bayi\Laravel\WebhookImzasi::class)
 *       ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
 *
 * .env: VS_BAYI_WEBHOOK_GIZLI=whsec_...
 */
class WebhookImzasi
{
    public function handle(Request $request, Closure $sonraki)
    {
        $ayar = (array) config('verisunucu-bayi', []);
        try {
            $olay = Webhook::dogrula($request->getContent(), (string) $request->header('X-Verisunucu-Imza', ''), (string) ($ayar['webhook_gizli'] ?? ''),
                (int) ($ayar['webhook_tolerans'] ?? 300));
        } catch (\UnexpectedValueException $e) {
            return response()->json(['ok' => false, 'mesaj' => $e->getMessage()], 400);
        }
        $request->attributes->set('verisunucu_olay', $olay);
        return $sonraki($request);
    }
}
