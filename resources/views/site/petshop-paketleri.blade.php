@extends('layouts.site')

@section('title', 'Petshop Web Paketleri | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development'))
@section('meta_description', 'Eskişehir ve Türkiye geneli petshop işletmeleri için 10 günde anahtar teslim vitrin sitesi, yönetim panelli Petshop CMS ve isteğe bağlı yazılım güncelleme lisansı.')

@section('before_header')
    @include('site.partials.promo-banner')
@endsection

@section('content')
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8 12.3l2.6 2.6L16.2 9.3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 9l6 6M15 9l-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
        <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5.2l3.2 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="i-wallet" viewBox="0 0 24 24"><path d="M4 7.5A2.5 2.5 0 016.5 5H18v3M4 7.5V17a2 2 0 002 2h14v-11H6.5A2.5 2.5 0 014 7.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="16.5" cy="13.5" r="1.3" fill="currentColor"/></symbol>
        <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 11v5.5M12 7.6v.1" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></symbol>
    </svg>

    <section class="page-intro">
        <div class="wrap">
            <h1>Petshop'lar için anahtar teslim web siteleri</h1>
            <p>İster hızlı ve sade bir vitrin sitesi, ister tüm kontrolün sizde olduğu yönetim panelli sistem. 10 günde anahtar teslim kurulum, şeffaf süreç.</p>
            <div class="hero-actions">
                <a class="btn btn-ink" href="#paketler">Paketleri inceleyin</a>
                <a class="btn btn-line" href="#teklif-formu">Teklif alın</a>
            </div>
        </div>
    </section>

    {{-- Paketler --}}
    <section id="paketler" class="ps-section" aria-labelledby="paketler-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="paketler-baslik">İki ana paket</h2>
                <p>Eskişehir ve Türkiye geneli petshop işletmelerinin ihtiyaçlarına göre hazırlanmış, hızlı yayına alınan web paketleri.</p>
            </div>

            <div class="packages">
                <article class="package">
                    <div class="package-top">
                        <span class="package-no">Paket 1</span>
                        <span class="package-tag">Hızlı ve sade vitrin</span>
                    </div>
                    <h3>Standart Vitrin Paketi</h3>
                    <div>
                        <p class="package-desc">Mağazanızı hızlı ve profesyonel şekilde dijitalde tanıtmak için mobil uyumlu, anahtar teslim vitrin sitesi.</p>
                        <p class="price-terms">
                            <span><svg class="ico"><use href="#i-wallet"/></svg>%50 başlangıçta, %50 teslimde</span>
                            <span><svg class="ico"><use href="#i-clock"/></svg>10 günde anahtar teslim</span>
                        </p>
                    </div>
                    <ul class="checks">
                        <li><svg class="ico"><use href="#i-check"/></svg><span>1 yıl <strong>.com.tr</strong> veya <strong>.com</strong> domain, hosting, SSL ve 1 adet <strong>info@</strong> kurumsal e-posta</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span>Logonuza ve renklerinize özel, <strong>%100 mobil uyumlu</strong> vitrin tasarımı</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span>Üst duyuru bandı, ürün kategorileri, hizmetler, çalışılan markalar ve çalışma saatleri</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Canlı Google yorumları</strong> (yalnızca 4 ve 5 yıldızlı yorumlar otomatik yayınlanır)</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span>Google Haritalar yol tarifi, hızlı iletişim ve spam korumalı iletişim formu</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span>Google Haritalar profil bağlantısı ve temel yerel SEO uyumu</span></li>
                    </ul>
                    <a class="btn btn-line" href="#teklif-formu" data-pick-package="Petshop - Standart Vitrin Paketi">
                        Standart Vitrin için teklif alın
                    </a>
                </article>

                <article class="package package-featured">
                    <div class="package-top">
                        <span class="package-no">Paket 2</span>
                        <span class="package-tag">Yönetim panelli üst paket</span>
                    </div>
                    <h3>Petshop CMS Paketi (Yönetim Panelli)</h3>
                    <div>
                        <p class="package-desc">Türkçe yönetim paneli, 5 hazır tema, canlı renk özelleştirme ve ürün yönetimiyle tam kontrol sunan petshop sistemi.</p>
                        <p class="price-terms">
                            <span><svg class="ico"><use href="#i-wallet"/></svg>%50 başlangıçta, %50 teslimde</span>
                            <span><svg class="ico"><use href="#i-clock"/></svg>10 günde anahtar teslim</span>
                        </p>
                    </div>
                    <p class="package-lead">Standart Vitrin'in tüm özelliklerine ek olarak:</p>
                    <ul class="checks">
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Kolay Türkçe yönetim paneli (CMS):</strong> Tüm site ayarlarını ve içerikleri istediğiniz zaman kendiniz düzenleyin.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>5 hazır tema:</strong> 5 farklı tasarım arasında dilediğiniz zaman geçiş yapın.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Canlı renk özelleştirme:</strong> Site renklerini marka kimliğinize göre panelden kendiniz değiştirin.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Ürün ekleme ve düzenleme:</strong> Ürünlerinizi, fotoğraflarınızı, kategorilerinizi ve açıklamalarınızı kendiniz yönetin.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span>1 yıl <strong>.com.tr / .com</strong> domain, hosting, SSL, kurumsal e-posta, canlı 4–5 yıldız Google yorumları, Google Haritalar ve yerel SEO</span></li>
                    </ul>
                    <a class="btn btn-fire" href="#teklif-formu" data-pick-package="Petshop CMS Paketi (Yönetim Panelli)">
                        Petshop CMS için teklif alın
                    </a>
                </article>
            </div>

            <div class="compare">
                <h3>Hızlı karşılaştırma</h3>
                <p>İki paketin temel farkları tek tabloda.</p>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Özellik</th>
                                <th scope="col">Standart Vitrin</th>
                                <th scope="col" class="col-cms">Petshop CMS (Yönetim Panelli)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row">Yönetim paneli</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Türkçe yönetim paneli (CMS)</span></td></tr>
                            <tr><th scope="row">5 tema seçimi</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>5 hazır tema arasında geçiş</span></td></tr>
                            <tr><th scope="row">Canlı renk düzenleme</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Panelden canlı özelleştirme</span></td></tr>
                            <tr><th scope="row">Ürün ekleme / düzenleme</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Ürün, fotoğraf ve kategori yönetimi</span></td></tr>
                            <tr><th scope="row">1 yıl domain / hosting / SSL</th><td><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil (+ info@ e-posta)</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil (+ kurumsal e-posta)</span></td></tr>
                            <tr><th scope="row">Teslim süresi</th><td><span class="yes"><svg class="ico"><use href="#i-clock"/></svg>10 gün</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-clock"/></svg>10 gün</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Teslimat süreci --}}
    <section id="teslimat-sureci" class="ps-section" aria-labelledby="teslimat-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="teslimat-baslik">10 günde, 3 adımda teslim</h2>
                <p>Siparişten yayına kadar net ve planlı bir takvim.</p>
            </div>

            <ol class="timeline">
                <li><h3>1–2. gün</h3><p>Bilgi ve mağaza görsellerinin alınması, %50 başlangıç ödemesi, alan adı ve hosting tescili.</p></li>
                <li><h3>4–6. gün</h3><p>Mağazanıza özel hazırlanan taslağın ön izlemesi ve son düzenlemeler.</p></li>
                <li><h3>10. gün</h3><p>Sitenin yayına alınması, kalan %50 ödeme ve gerekli tüm panel bilgilerinin yazılı teslimi.</p></li>
            </ol>
        </div>
    </section>

    {{-- SSS --}}
    @include('site.partials.faq-section', ['faqs' => $faqs])

    {{-- GELİŞMİŞ TEKLİF FORMU --}}
    @include('site.partials.quote-form', [
        'quoteType' => 'petshop_quote',
        'heading' => "Petshop'unuz için teklif alın",
        'subheading' => 'Standart Vitrin veya Petshop CMS paketi hakkında detaylı bilgi, demo ve size özel teklif için formu doldurun.',
        'packages' => ['Petshop - Standart Vitrin Paketi', 'Petshop CMS Paketi (Yönetim Panelli)'],
    ])
@endsection
