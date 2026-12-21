<!DOCTYPE html>
<html lang="tr">
<head>
    @php
        $siteName = $siteSettings['site_name'] ?? 'Alaz Development';
        $titleSuffix = $siteSettings['meta_title_suffix'] ?? $siteName;
        $defaultDesc = $siteSettings['default_meta_description'] ?? 'Alaz Development, kendi mobil uygulamalarını ve web çözümlerini geliştiren bağımsız yazılım stüdyosu.';
        $defaultOg = ! empty($siteSettings['default_og_image'])
            ? (str_starts_with($siteSettings['default_og_image'], 'http') ? $siteSettings['default_og_image'] : asset(ltrim($siteSettings['default_og_image'], '/')))
            : asset('assets/img/logo.png');

        $ga4Id = trim((string) ($siteSettings['google_analytics_id'] ?? ''));
        $gtmId = trim((string) ($siteSettings['gtm_id'] ?? ''));
        $pixelId = trim((string) ($siteSettings['meta_pixel_id'] ?? ''));
        $gscCode = trim((string) ($siteSettings['google_site_verification'] ?? ''));
        $orgJsonLd = $siteSettings['organization_json_ld'] ?? null;
        if (is_array($orgJsonLd)) {
            $orgJsonLd = json_encode($orgJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteName)</title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    <meta name="theme-color" content="#EDEFF0">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

    {{-- Open Graph & Twitter --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('meta_description', $defaultDesc)">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', $defaultOg)">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteName)">
    <meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
    <meta name="twitter:image" content="@yield('og_image', $defaultOg)">

    @if ($gscCode !== '')
        <meta name="google-site-verification" content="{{ $gscCode }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,300..800&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=7') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/alaz-extensions.css?v=1') }}">
    <script>document.documentElement.classList.add("js");</script>

    {{-- Google Analytics 4 --}}
    @if ($ga4Id !== '')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4Id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($ga4Id));
        </script>
    @endif

    {{-- Google Tag Manager --}}
    @if ($gtmId !== '')
        <script>
            window.dataLayer = window.dataLayer || [];
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtmId));
        </script>
    @endif

    {{-- Meta Pixel --}}
    @if ($pixelId !== '')
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @json($pixelId));
            fbq('track', 'PageView');
        </script>
    @endif

    {{-- Global Organization JSON-LD --}}
    @if (is_string($orgJsonLd) && trim($orgJsonLd) !== '')
        <script type="application/ld+json">{!! $orgJsonLd !!}</script>
    @endif

    @stack('json_ld')

    @if (! empty($siteSettings['head_scripts']))
        {!! $siteSettings['head_scripts'] !!}
    @endif

    @stack('head')
</head>
<body>
    @if ($pixelId !== '')
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ urlencode($pixelId) }}&ev=PageView&noscript=1" alt="" /></noscript>
    @endif

    <a class="skip" href="#icerik">İçeriğe geç</a>

    @yield('before_header')

    <header class="site-header" data-header>
        <div class="wrap header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="{{ $siteName }} ana sayfa">
                <img src="{{ asset('assets/img/logo.png') }}" alt="" width="42" height="42">
                <span class="brand-word">Alaz <span>Development</span></span>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>
                <span class="sr">Menüyü aç</span>
                <span class="menu-bars" aria-hidden="true"></span>
            </button>

            <nav class="site-nav" id="site-nav" aria-label="Ana menü">
                <ul>
                    <li><a href="{{ url('/uygulamalar') }}" @if(request()->is('uygulamalar')) aria-current="page" @endif>Uygulamalar</a></li>
                    <li><a href="{{ url('/klinik-paketleri') }}" @if(request()->is('klinik-paketleri')) aria-current="page" @endif>Klinik paketleri</a></li>
                    <li><a href="{{ url('/petshop-paketleri') }}" @if(request()->is('petshop-paketleri')) aria-current="page" @endif>Petshop paketleri</a></li>
                    <li><a href="{{ url('/blog') }}" @if(request()->is('blog*')) aria-current="page" @endif>Blog</a></li>
                    @foreach ($headerPages as $navPage)
                        <li><a href="{{ url('/'.$navPage->slug) }}" @if(request()->is($navPage->slug)) aria-current="page" @endif>{{ $navPage->title }}</a></li>
                    @endforeach
                    <li><a href="{{ request()->is('/') ? '#iletisim' : url('/#iletisim') }}">İletişim</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="icerik">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="brand brand-light">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="" width="38" height="38">
                    <span class="brand-word">Alaz <span>Development</span></span>
                </a>
                <p>{{ $siteSettings['footer_text'] ?? 'Hayatınızı kolaylaştırırken eğlence katan, pratik mobil deneyimler.' }}</p>
                @if ($socialLinks->isNotEmpty())
                    <div class="social-row">
                        @foreach ($socialLinks as $social)
                            <a class="social-chip" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <nav class="footer-col" aria-label="Sayfalar">
                <h3>Sayfalar</h3>
                <ul>
                    <li><a href="{{ url('/uygulamalar') }}">Uygulamalar</a></li>
                    <li><a href="{{ url('/klinik-paketleri') }}">Klinik paketleri</a></li>
                    <li><a href="{{ url('/petshop-paketleri') }}">Petshop paketleri</a></li>
                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                    @foreach ($footerPages as $fp)
                        <li><a href="{{ url('/'.$fp->slug) }}">{{ $fp->title }}</a></li>
                    @endforeach
                    <li><a href="{{ url('/#iletisim') }}">İletişim</a></li>
                </ul>
            </nav>

            <nav class="footer-col" aria-label="Yasal">
                <h3>Yasal</h3>
                <ul>
                    @if ($footerLegalPages->isNotEmpty())
                        @foreach ($footerLegalPages as $lp)
                            <li><a href="{{ url('/'.$lp->slug) }}">{{ $lp->title }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ url('/gizlilik-sozlesmesi') }}">Gizlilik sözleşmesi</a></li>
                        <li><a href="{{ url('/kullanim-kosullari') }}">Kullanım koşulları</a></li>
                        <li><a href="{{ url('/kvkk') }}">KVKK aydınlatma metni</a></li>
                    @endif
                </ul>
            </nav>
        </div>
        <div class="wrap footer-bottom">
            <p>{{ $siteSettings['copyright_text'] ?? '© 2026 Alaz Development. Tüm hakları saklıdır.' }}</p>
        </div>
    </footer>

    <script src="{{ asset('assets/js/main.js?v=4') }}" defer></script>

    @if (session('lead_submitted_type'))
        <script>
            window.addEventListener('load', function () {
                if (typeof window.fbq === 'function') {
                    window.fbq('track', 'Lead', { content_category: @json(session('lead_submitted_type')) });
                }
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({ event: 'form_lead_submit', form_type: @json(session('lead_submitted_type')) });
            });
        </script>
    @endif

    @if (! empty($siteSettings['body_scripts']))
        {!! $siteSettings['body_scripts'] !!}
    @endif

    @stack('scripts')
</body>
</html>
