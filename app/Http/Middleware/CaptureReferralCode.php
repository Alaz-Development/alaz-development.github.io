<?php

namespace App\Http\Middleware;

use App\Models\ReferralCode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CaptureReferralCode
{
    public const COOKIE_NAME = 'alaz_ref';

    public function handle(Request $request, Closure $next): Response
    {
        $rawRef = $request->query('ref');
        $capturedCode = null;

        if (is_string($rawRef) && trim($rawRef) !== '') {
            $normalized = ReferralCode::normalizeCode($rawRef);

            if ($normalized !== '') {
                try {
                    if (Schema::hasTable('referral_codes')) {
                        $referral = ReferralCode::findByCode($normalized);
                        if ($referral !== null && $referral->validateForScope()['valid']) {
                            $capturedCode = $referral->code;

                            $sessionKey = 'referral_clicked_'.$referral->id;
                            if ($request->hasSession() && ! $request->session()->has($sessionKey)) {
                                $referral->increment('clicks_count');
                                $request->session()->put($sessionKey, true);
                            }
                        }
                    }
                } catch (Throwable) {
                    // Kurulum öncesi veya DB erişim hatasında sayfa açılışını engelleme
                }
            }
        }

        $response = $next($request);

        if ($capturedCode !== null) {
            // 30 gün (43200 dakika) boyunca tarayıcıda sakla
            $response->headers->setCookie(cookie(
                name: self::COOKIE_NAME,
                value: $capturedCode,
                minutes: 43200,
                path: '/',
                secure: $request->isSecure(),
                httpOnly: false,
                sameSite: 'Lax',
            ));
        }

        return $response;
    }
}
