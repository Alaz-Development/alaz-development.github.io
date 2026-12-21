@if ((bool) ($siteSettings['promo_enabled'] ?? true))
    <div class="promo-banner" role="region" aria-label="Kampanya duyurusu">
        <div class="wrap promo-banner-inner">
            @if (! empty($siteSettings['promo_badge']))
                <span class="promo-badge"><span class="promo-dot" aria-hidden="true"></span>{{ $siteSettings['promo_badge'] }}</span>
            @endif
            <p class="promo-text">
                <strong>{{ $siteSettings['promo_text'] ?? 'Lansmana Özel %25 İndirim' }}</strong>
                @if (! empty($siteSettings['promo_quota']))
                    <span class="promo-quota">{{ $siteSettings['promo_quota'] }}</span>
                @endif
            </p>
            <a class="promo-cta" href="#teklif-formu">
                {{ $siteSettings['promo_cta_text'] ?? 'Teklif alın →' }}
            </a>
        </div>
    </div>
@endif
