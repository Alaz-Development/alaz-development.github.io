@extends('layouts.site')

@section('title', 'Klinik Web Paketleri | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development'))
@section('meta_description', 'Psikolog, psikolojik danışman, aile danışmanı, diyetisyen ve dil-konuşma terapistleri için anahtar teslim web sitesi, randevu takvimi ve danışan yönetimi paketleri. Başlangıç, Profesyonel ve Premium paket karşılaştırması.')

@section('before_header')
    @include('site.partials.promo-banner')
@endsection

@section('content')
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8 12.3l2.6 2.6L16.2 9.3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 9l6 6M15 9l-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8.5" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5.5 19.5a6.5 6.5 0 0113 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9.5" cy="8.5" r="3.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3.8 19a5.7 5.7 0 0111.4 0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="16.8" cy="9.5" r="2.4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16.2 14.3a4.5 4.5 0 014.3 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l7.5 3.2v5.4c0 4.6-3.2 7.8-7.5 9.4-4.3-1.6-7.5-4.8-7.5-9.4V6.2L12 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8.8 12.2l2.2 2.2 4.4-4.4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="i-lock" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="9.5" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8.5 11V8a3.5 3.5 0 017 0v3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
        <symbol id="i-server" viewBox="0 0 24 24"><rect x="4" y="4.5" width="16" height="6" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="4" y="13.5" width="16" height="6" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="8" cy="7.5" r="1" fill="currentColor"/><circle cx="8" cy="16.5" r="1" fill="currentColor"/></symbol>
        <symbol id="i-layers" viewBox="0 0 24 24"><path d="M12 4l8 4.2-8 4.3-8-4.3L12 4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 12.2l8 4.3 8-4.3M4 16l8 4.3 8-4.3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
        <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 11v5.5M12 7.6v.1" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></symbol>
    </svg>

    <section class="page-intro">
        <div class="wrap">
            <h1>Klinikler ve uzmanlar için web sitesi ve randevu sistemi</h1>
            <p>Kendi siteniz, randevu takviminiz ve danışan paneliniz tek pakette. Aylık SaaS kirası olmadan, her kliniğe özel domain ve veritabanıyla anahtar teslim kurulum.</p>
            <ul class="chips" aria-label="Desteklenen uzmanlık alanları">
                <li class="chip">Psikolog</li>
                <li class="chip">Klinik Psikolog</li>
                <li class="chip">Psikolojik Danışman</li>
                <li class="chip">Aile Danışmanı</li>
                <li class="chip">Diyetisyen</li>
                <li class="chip">Dil ve Konuşma Terapisti</li>
            </ul>
            <div class="hero-actions">
                <a class="btn btn-ink" href="#paketler">Paketleri inceleyin</a>
                <a class="btn btn-line" href="#karsilastirma">Paket karşılaştırması</a>
                <a class="btn btn-line" href="#teklif-formu">Teklif &amp; Demo Alın</a>
            </div>
        </div>
    </section>

    {{-- Paketler --}}
    <section id="paketler" class="ps-section" aria-labelledby="paketler-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="paketler-baslik">Üç paket: Başlangıç, Profesyonel ve Premium</h2>
                <p>Bireysel çalışan tek uzmandan çok uzmanlı kliniklere kadar ihtiyacınıza uygun kapsamı seçin; tek panelden kolayca yönetin.</p>
            </div>

            <div class="packages packages-3">
                <article class="package">
                    <div class="package-top">
                        <span class="package-no">Paket 1</span>
                        <span class="package-tag">Bireysel uzmanlar için</span>
                    </div>
                    <h3>Başlangıç Paketi</h3>
                    <div>
                        <p class="package-desc">Bireysel çalışan tek uzman için profesyonel tanıtım sitesi, randevu takvimi, danışan yönetimi ve KVKK dijital onam.</p>
                        <p class="price-terms">
                            <span><svg class="ico"><use href="#i-user"/></svg>En fazla 1 uzman</span>
                            <span><svg class="ico"><use href="#i-server"/></svg>İlk yıl domain, hosting ve kurulum dahil</span>
                        </p>
                    </div>
                    <ul class="checks">
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>10 hazır klinik ve diyetisyen teması:</strong> Canlı önizlemeyle tema seçin; renk paleti, logo, iletişim bilgileri ve sayfa bölümlerini panelden kolayca düzenleyin.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Kurumsal site, blog ve SEO:</strong> Hizmetler, Hakkımızda, Ekip, SSS, özel sayfalar, iletişim formu gelen kutusu, görselli blog, Google Analytics 4 ve Meta Pixel.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Dinamik randevu takvimi:</strong> Sürükle-bırak ve süre ayarlı takvim, çalışma saatleri ve mola yönetimi, siteden tıklanabilir boş saat seçimi ve tekrarlayan toplu randevu.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Danışan kartı ve Excel içe aktarma:</strong> Sekmeli profil, randevu geçmişi, şifreli T.C. kimlik ve telefon saklama; Excel'den toplu içeri aktarma.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Bireysel ve otomatik SMS hizmeti:</strong> Randevu oluşturma/iptal bildirimleri, otomatik hatırlatma SMS'i, şablonlar ve İYS filtresi.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>KVKK ve kâğıtsız dijital onam:</strong> Taslak/yayın kontrollü KVKK metinleri; merkezde veya 72 saatlik güvenli link ile dijital imza.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Bağımsız kurulum ve tek tıkla güncelleme:</strong> Kliniğinize özel sunucu ve veritabanı, yönetici/uzman rol ayrımı.</span></li>
                    </ul>
                    <a class="btn btn-line" href="#teklif-formu" data-pick-package="Klinik - Başlangıç Paketi">
                        Başlangıç Paketi için teklif alın
                    </a>
                </article>

                <article class="package package-pro">
                    <div class="package-top">
                        <span class="package-no">Paket 2</span>
                        <span class="package-tag">Büyüyen ofisler için</span>
                    </div>
                    <h3>Profesyonel Paket</h3>
                    <div>
                        <p class="package-desc">2 uzmanlı klinikler ve danışanlarına özel portal, şifreli seans notları ve toplu SMS sunmak isteyen ofisler için.</p>
                        <p class="price-terms">
                            <span><svg class="ico"><use href="#i-users"/></svg>En fazla 2 uzman</span>
                            <span><svg class="ico"><use href="#i-server"/></svg>İlk yıl domain, hosting ve kurulum dahil</span>
                        </p>
                    </div>
                    <p class="package-lead">Başlangıç Paketi'ndeki tüm özelliklere ek olarak:</p>
                    <ul class="checks">
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>2 uzman kapasitesi ve ortak danışan takibi:</strong> En fazla 2 aktif uzman, bir danışanı birden fazla uzmana bağlama ve tam veri gizliliği.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Renkli çoklu takvim:</strong> Uzman bazlı renk paleti ve tıklanabilir uzman filtresi ile iki uzmanın programını tek bakışta takip edin.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Danışan Portalı:</strong> Danışanlar giriş yaparak randevularını görür, yeni randevu talep eder, KVKK belgelerini dijital imzalar.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Kolay kayıt ve tek tıkla şifre linki:</strong> Kendi kendine kayıt ve 60 dakikalık güvenli şifre belirleme linki.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Uzmana özel şifreli seans notları:</strong> Her uzmana özel şifrelemeyle tam gizlilik; <strong>yönetici dahil başka hiç kimse</strong> okuyamaz.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Toplu SMS gönderimi:</strong> Seçili veya filtrelenmiş danışan gruplarına tek seferde duyuru SMS'i.</span></li>
                    </ul>
                    <a class="btn btn-ink" href="#teklif-formu" data-pick-package="Klinik - Profesyonel Paket">
                        Profesyonel Paket için teklif alın
                    </a>
                </article>

                <article class="package package-featured">
                    <div class="package-top">
                        <span class="package-no">Paket 3</span>
                        <span class="package-tag">En kapsamlı paket</span>
                    </div>
                    <h3>Premium Paket</h3>
                    <div>
                        <p class="package-desc">Çok uzmanlı klinikler, diyetisyenler ve otomatik kampanya, ödev ve Havale/EFT takibiyle tam otomasyon isteyenler için.</p>
                        <p class="price-terms">
                            <span><svg class="ico"><use href="#i-users"/></svg>Sınırsız uzman</span>
                            <span><svg class="ico"><use href="#i-server"/></svg>İlk yıl domain, hosting, kurulum ve güncelleme dahil</span>
                        </p>
                    </div>
                    <p class="package-lead">Profesyonel Paket'teki tüm özelliklere ek olarak:</p>
                    <ul class="checks">
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Sınırsız uzman desteği:</strong> Uzman sayısı sınırı olmadan çoklu uzman, renkli takvim ve sıkı rol gizliliği.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Tek tıkla hatırlatma ve danışan mesajı:</strong> Takvim ve danışan ekranlarından hızlı randevu hatırlatması.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Otomatik doğum günü ve geri kazanım kampanyaları:</strong> Otomatik kutlama ve uzun süredir gelmeyen danışan kampanyaları.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Danışan doküman ve ödev paylaşımı:</strong> Dosya, PDF, form ve ödev gönderimi; portal üzerinden tamamlama takibi.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Havale/EFT &amp; IBAN seans siparişi takibi:</strong> 10 haneli benzersiz açıklama kodu, ödeme onayı ve otomatik randevu bağlantısı.</span></li>
                        <li><svg class="ico"><use href="#i-check"/></svg><span><strong>Diyetisyenlere özel modüller:</strong> Görsel vücut ölçümü, 8 metrikli gelişim grafiği ve gün bazlı renkli diyet listesi takibi.</span></li>
                    </ul>
                    <a class="btn btn-fire" href="#teklif-formu" data-pick-package="Klinik - Premium Paket">
                        Premium Paket için teklif alın
                    </a>
                </article>
            </div>

            <div id="karsilastirma" class="compare compare-3">
                <h3>Detaylı paket karşılaştırması</h3>
                <p>Başlangıç, Profesyonel ve Premium paketlerdeki tüm ortak ve ek özellikler tek tabloda.</p>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Özellik</th>
                                <th scope="col">Başlangıç</th>
                                <th scope="col" class="col-pro">Profesyonel</th>
                                <th scope="col" class="col-cms">Premium</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="compare-group"><th colspan="4" scope="colgroup">Kapasite &amp; Altyapı</th></tr>
                            <tr><th scope="row">Aktif uzman sayısı</th><td><span class="yes"><svg class="ico"><use href="#i-user"/></svg>En fazla 1 uzman</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-users"/></svg>En fazla 2 uzman</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-users"/></svg>Sınırsız uzman</span></td></tr>
                            <tr><th scope="row">Bağımsız kurulum, rol ayrımı ve tek tıkla güncelleme</th><td><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Uzman bazlı veri gizliliği</th><td><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr class="compare-group"><th colspan="4" scope="colgroup">Danışan Portalı &amp; Şifreli Seans Notları</th></tr>
                            <tr><th scope="row">Danışan Portalı (giriş, randevu takibi, talep, dijital onam)</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Uzmana özel şifreli seans notları</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Toplu SMS gönderimi</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr class="compare-group"><th colspan="4" scope="colgroup">Otomasyon, Ödev, Havale/EFT &amp; Diyetisyen Modülleri</th></tr>
                            <tr><th scope="row">Doğum günü ve geri kazanım kampanyaları</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Danışana dosya, PDF ve ödev paylaşımı</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Havale/EFT &amp; IBAN seans siparişi takibi</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span></td></tr>
                            <tr><th scope="row">Diyetisyen modülleri (vücut ölçümü, 8 metrik grafik, diyet listesi)</th><td><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-pro"><span class="no"><svg class="ico"><use href="#i-x"/></svg>Yok</span></td><td class="col-cms"><span class="yes"><svg class="ico"><use href="#i-check"/></svg>Dahil</span><span class="diet-tag">(Diyetisyen)</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Gizlilik, KVKK ve Temalar --}}
    <section id="gizlilik" class="ps-section" aria-labelledby="gizlilik-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="gizlilik-baslik">Gizlilik odaklı mimari ve 10 hazır tema</h2>
                <p>Sağlık ve danışmanlık verilerinin hassasiyeti düşünülerek tasarlanmış, her kliniğe özel bağımsız altyapı.</p>
            </div>

            <div class="highlights">
                <article class="highlight-card">
                    <h3><svg class="ico"><use href="#i-server"/></svg>Bağımsız yapı, aylık SaaS kirası yok</h3>
                    <p>Her kliniğin kendi alan adı, kendi sunucusu ve yalnızca kendine ait veritabanı vardır. Verileriniz başka kliniklerle aynı ortamda tutulmaz.</p>
                </article>
                <article class="highlight-card">
                    <h3><svg class="ico"><use href="#i-lock"/></svg>Üçlü rol ayrımı ve şifreli seans notları</h3>
                    <p>Yönetici sistem ayarlarını ve uzmanları yönetir ancak seans notlarını göremez. Her uzman yalnızca kendine bağlı danışanları ve kendi notlarını görür.</p>
                </article>
                <article class="highlight-card">
                    <h3><svg class="ico"><use href="#i-shield"/></svg>Hassas veri koruması ve KVKK</h3>
                    <p>T.C. kimlik ve telefon numaraları veritabanında şifreli saklanır. Seans notları her uzmana özel anahtarla şifrelenir.</p>
                </article>
                <article class="highlight-card">
                    <h3><svg class="ico"><use href="#i-layers"/></svg>Mesleğe göre uyarlanan dil ve modüller</h3>
                    <p>Psikolog, klinik psikolog, psikolojik danışman, aile danışmanı, diyetisyen ve dil-konuşma terapisti seçenekleriyle unvanlar otomatik uyarlanır.</p>
                </article>
            </div>

            <div class="theme-groups">
                <article class="theme-group">
                    <h3>5 genel klinik teması</h3>
                    <p>Psikoloji, danışmanlık ve terapi merkezleri için 5 hazır tasarım; marka renkleri panelden canlı değiştirilir.</p>
                    <ul class="theme-pills">
                        <li class="theme-pill"><span class="theme-dot" style="background:#4F6F52"></span>Huzur — Sakin</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#1F3A5F"></span>Denge — Kurumsal</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#6D5A8C"></span>Nefes — Samimi</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#1E1E1E"></span>Yalın — Minimal</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#2E7D32"></span>Bahar — Enerjik</li>
                    </ul>
                </article>

                <article class="theme-group theme-group-diet">
                    <h3>5 diyetisyen teması</h3>
                    <p>Beslenme ve diyet uzmanlarına özel tasarlanmış, organik ve klinik atmosferli 5 hazır tasarım.</p>
                    <ul class="theme-pills">
                        <li class="theme-pill"><span class="theme-dot" style="background:#2D5A27"></span>Avokado — Taze &amp; Organik</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#C2410C"></span>Narenciye — Dinamik &amp; Fit</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#1E5670"></span>Akdeniz — Akdeniz Mutfağı</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#4A553B"></span>Zeytin — Bütüncül &amp; Şık</li>
                        <li class="theme-pill"><span class="theme-dot" style="background:#0F766E"></span>Detoks — Klinik &amp; Ferah</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- SSS --}}
    @include('site.partials.faq-section', ['faqs' => $faqs])

    {{-- GELİŞMİŞ TEKLİF FORMU --}}
    @include('site.partials.quote-form', [
        'quoteType' => 'klinik_quote',
        'heading' => 'Kliniğiniz için demo ve teklif alın',
        'subheading' => 'İhtiyacınıza en uygun paketi seçin; canlı temalar, kurulum takvimi ve size özel fiyat teklifiyle dönüş yapalım.',
        'packages' => ['Klinik - Başlangıç Paketi', 'Klinik - Profesyonel Paket', 'Klinik - Premium Paket'],
    ])
@endsection

@push('scripts')
<script>
(function () {
    var params = new URLSearchParams(window.location.search);
    if (params.get("uzman") !== "diyetisyen") return;

    var h1 = document.querySelector(".page-intro h1");
    var lead = document.querySelector(".page-intro p");
    if (h1) h1.textContent = "Diyetisyenler için web sitesi, danışan paneli ve ölçüm takibi";
    if (lead) lead.textContent = "5 hazır diyetisyen teması, gün bazlı renkli diyet listesi, 8 metrikli gelişim grafiği ve online randevu tek pakette. Aylık SaaS kirası olmadan, size özel domain ve veritabanıyla anahtar teslim.";

    document.querySelectorAll(".chips .chip").forEach(function (chip) {
        if (chip.textContent.trim() === "Diyetisyen") {
            chip.style.background = "#FF6B00";
            chip.style.color = "#1A1A1A";
            chip.style.fontWeight = "700";
            chip.parentNode.prepend(chip);
        }
    });
})();
</script>
@endpush
