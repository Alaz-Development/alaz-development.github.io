<?php

namespace Database\Seeders;

use App\Enums\AppStage;
use App\Enums\FaqGroup;
use App\Enums\PageType;
use App\Models\AppItem;
use App\Models\Faq;
use App\Models\Page;
use App\Models\PostCategory;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class AlazContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $apps = $this->seedApps();
        $this->seedPages($apps);
        $this->seedBlogCategories();
        $this->seedFaqs();
    }

    private function seedSettings(): void
    {
        $defaults = [
            // Genel & Marka
            'site_name' => 'Alaz Development',
            'site_tagline' => 'Hayatı biraz kolaylaştıran uygulamalar.',
            'hero_title' => 'Hayatı biraz kolaylaştıran uygulamalar.',
            'hero_lead' => 'Alaz Development, kendi mobil uygulamalarını tasarlayıp geliştiren bağımsız bir yazılım stüdyosu. Günlük işleri pratikleştiren, içine biraz da eğlence katan ürünler yapıyoruz.',
            'footer_text' => 'Hayatınızı kolaylaştırırken eğlence katan, pratik mobil deneyimler.',
            'copyright_text' => '© 2026 Alaz Development. Tüm hakları saklıdır.',

            // İletişim (WhatsApp numarası bilinçli olarak kaldırıldı)
            'contact_email' => 'info@alazdevelopment.com',
            'contact_phone' => '',
            'contact_address' => 'Eskişehir, Türkiye',
            'working_hours' => 'Hafta içi 09:00 – 18:00',
            'notification_email' => 'info@alazdevelopment.com',
            'send_email_notifications' => '1',

            // Sosyal Medya
            'social_links' => [
                ['platform' => 'instagram', 'label' => 'Instagram', 'url' => '', 'is_active' => false],
                ['platform' => 'x', 'label' => 'X (Twitter)', 'url' => '', 'is_active' => false],
                ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => '', 'is_active' => false],
                ['platform' => 'github', 'label' => 'GitHub', 'url' => 'https://github.com/Alaz-Development', 'is_active' => true],
                ['platform' => 'youtube', 'label' => 'YouTube', 'url' => '', 'is_active' => false],
            ],

            // Kampanya Duyuru Bandı (Klinik & Petshop)
            'promo_enabled' => '1',
            'promo_badge' => '%25 İndirim',
            'promo_text' => 'Lansmana Özel %25 İndirim',
            'promo_quota' => '(Sınırlı Kontenjan)',
            'promo_cta_text' => 'Teklif alın →',

            // SEO, Analitik ve JSON-LD
            'meta_title_suffix' => 'Alaz Development',
            'default_meta_description' => 'Alaz Development, Dini Ajandam, Ebced Hesaplayıcı & Uyum, Vinil Ustası ve Lahmacun Ustası uygulamalarını geliştiren bağımsız bir yazılım stüdyosudur.',
            'default_og_image' => 'assets/img/logo.png',
            'google_analytics_id' => '',
            'gtm_id' => 'GTM-PMMQLJNF',
            'meta_pixel_id' => '1851953602711787',
            'google_site_verification' => '',
            'head_scripts' => '',
            'body_scripts' => '',
            'organization_json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Alaz Development',
                'url' => 'https://alazdevelopment.com',
                'logo' => 'https://alazdevelopment.com/assets/img/logo.png',
                'email' => 'info@alazdevelopment.com',
                'description' => 'Bağımsız mobil uygulama ve web yazılım stüdyosu.',
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'robots_txt' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /install\n\nSitemap: https://alazdevelopment.com/sitemap.xml\n",
            'app_ads_txt' => 'google.com, pub-2171908341466488, DIRECT, f08c47fec0942fa0',
        ];

        foreach ($defaults as $key => $value) {
            if (! SiteSetting::query()->where('key', $key)->exists()) {
                SiteSetting::setValue($key, $value, 'general');
            }
        }
    }

    /**
     * @return array<string, AppItem>
     */
    private function seedApps(): array
    {
        $items = [
            [
                'slug' => 'dini-ajandam',
                'name' => 'Dini Ajandam',
                'tagline' => 'İbadetlerinizi düzenli takip etmenizi sağlayan, motive eden ve pratik bir ajanda.',
                'logo' => 'assets/img/logo_dini_ajandam.png',
                'platforms' => ['android', 'ios'],
                'platform_label' => 'Android ve iOS',
                'stage' => AppStage::Live,
                'progress' => 100,
                'version' => '1.0',
                'changelog' => "Google Play ve App Store'da yayında.",
                'links' => [
                    [
                        'label' => 'Google Play',
                        'type' => 'google_play',
                        'url' => 'https://play.google.com/store/apps/details?id=com.alazdevelopment.diniajandam',
                        'is_active' => true,
                    ],
                    [
                        'label' => 'App Store',
                        'type' => 'app_store',
                        'url' => 'https://apps.apple.com/us/app/dini-ajandam/id6769323705',
                        'is_active' => true,
                    ],
                ],
                'privacy_page_slug' => 'dini-ajandam-gizlilik',
                'terms_page_slug' => 'dini-ajandam-kosullar',
                'is_featured' => true,
                'show_in_orbit' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'ebced',
                'name' => 'Ebced Hesaplayıcı & Uyum',
                'tagline' => 'İsimlerin ebced değerini ve iki isim arasındaki uyumu hesaplar.',
                'logo' => 'assets/img/logo_ebced_hesaplayici_uyum.png',
                'platforms' => ['android'],
                'platform_label' => 'Android',
                'stage' => AppStage::Live,
                'progress' => 100,
                'version' => '1.0',
                'changelog' => "Google Play'de yayında.",
                'links' => [
                    [
                        'label' => 'Google Play',
                        'type' => 'google_play',
                        'url' => 'https://play.google.com/store/apps/details?id=com.alazdevelopment.ebcedhesaplayici',
                        'is_active' => true,
                    ],
                ],
                'privacy_page_slug' => 'ebced-hesaplayici-gizlilik',
                'terms_page_slug' => 'ebced-hesaplayici-kosullar',
                'is_featured' => false,
                'show_in_orbit' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'vinil-ustasi',
                'name' => 'Vinil Ustası',
                'tagline' => "Mobil oyun. Google Play'de yayında.",
                'logo' => 'assets/img/logo_vinil_ustasi.png',
                'platforms' => ['android'],
                'platform_label' => 'Android',
                'stage' => AppStage::Live,
                'progress' => 100,
                'version' => '1.0',
                'changelog' => "Google Play'de yayında.",
                'links' => [
                    [
                        'label' => 'Google Play',
                        'type' => 'google_play',
                        'url' => 'https://play.google.com/store/apps/details?id=com.alazdevelopment.vinilustasi',
                        'is_active' => true,
                    ],
                ],
                'privacy_page_slug' => 'vinil-ustasi-gizlilik',
                'terms_page_slug' => 'vinil-ustasi-kosullar',
                'is_featured' => false,
                'show_in_orbit' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'lahmacun-ustasi',
                'name' => 'Lahmacun Ustası',
                'tagline' => "Gaziantep'ten başlayıp yeni şehirlere uzanan, hızlı ve lezzetli bir lahmacun dükkânı oyunu.",
                'logo' => 'assets/img/logo_lahmacun_ustasi.png',
                'platforms' => ['android'],
                'platform_label' => 'Android',
                'stage' => AppStage::Live,
                'progress' => 100,
                'version' => '1.0',
                'changelog' => "Google Play'de yayında.",
                'links' => [
                    [
                        'label' => 'Google Play',
                        'type' => 'google_play',
                        'url' => 'https://play.google.com/store/apps/details?id=com.alazdevelopment.lahmacunustasi',
                        'is_active' => true,
                    ],
                ],
                'privacy_page_slug' => 'lahmacun-ustasi-gizlilik',
                'terms_page_slug' => 'lahmacun-ustasi-kosullar',
                'is_featured' => false,
                'show_in_orbit' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        $map = [];
        foreach ($items as $data) {
            $map[$data['slug']] = AppItem::query()->firstOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }

        return $map;
    }

    /**
     * @param  array<string, AppItem>  $apps
     */
    private function seedPages(array $apps): void
    {
        $pages = [
            [
                'slug' => 'gizlilik-sozlesmesi',
                'title' => 'Gizlilik Sözleşmesi',
                'type' => PageType::Legal,
                'last_updated_label' => '9 Nisan 2026',
                'show_in_footer' => true,
                'footer_group' => 'legal',
                'sort_order' => 1,
                'meta_title' => 'Gizlilik Sözleşmesi | Alaz Development',
                'meta_description' => 'Alaz Development mobil uygulamaları ve web hizmetleri gizlilik politikası.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilmiş olan mobil ve web uygulamalarını ("Uygulamalar") kullanımınıza dair bilgilerin toplanması, kullanımı ve korunması koşullarını belirler. Eğlence katan pratik ve yenilikçi deneyimler sunma amacımıza hizmet ederken, kullanıcılarımızın gizliliğini en yüksek standartta korumayı taahhüt ediyoruz.</p>

<h2>1. Toplanan Veriler</h2>
<p>Uygulamamızı cihazınıza yüklediğinizde veya servislerimizi kullandığınızda sistemin çalışması ve deneyiminizi iyileştirmek adına log ve kullanım dataları otomatik olarak toplanabilir. Bunlar şunları içerebilir:</p>
<ul>
<li>Uygulama kullanım istatistikleri ve hataları (Crash logları)</li>
<li>Cihaz işletim sistemi, modeli ve tarayıcı bilgisi</li>
<li>Kullanıcılarımızın açık rızasıyla sunulan hesap bilgileri (örneğin kullanıcı adı ve kayıt esnasında istenilen minimum e-posta adresi bilgisi)</li>
</ul>

<h2>2. Verilerin Kullanım Amacı</h2>
<p>Topladığımız tüm bilgiler, "Hayatınızı kolaylaştırırken eğlence katan, pratik ve yenilikçi mobil deneyimlerle her anınızı daha verimli kılabilmek" amacımızı gerçekleştirmek için şu şekillerde kullanılır:</p>
<ul>
<li>Uygulamaların performansını iyileştirmek,</li>
<li>Olası güvenlik hatalarını anlık tespit edip gidermek,</li>
<li>Uygulama içi deneyimi kullanıcı davranışlarına göre optimize etmek.</li>
</ul>

<h2>3. Üçüncü Parti Hizmetler</h2>
<p>Mobil uygulamalarımızda deneyimi artırmak amacıyla Google Analytics, Firebase gibi üçüncü parti analiz ve reklam araçları kullanılabilir. Bu araçların kendi gizlilik sözleşmeleri bağlayıcı niteliktedir. Verileriniz, yasal bir zorunluluk haricinde kesinlikle reklam/pazarlama ajanslarıyla doğrudan özel kimlik barındıran şekillerde (satış amacıyla) paylaşılmaz.</p>

<h2>4. Veri Güvenliği</h2>
<p>Verileriniz uçtan uca modern güvenlik protokolleri ile korunmaktadır. Sunucularımızda saklanan tüm hassas veriler yetkisiz erişimlere ve sızıntılara karşı standart ötesi önlemlerle güvenlik altında tutulur.</p>

<h2>5. İletişim</h2>
<p>Gizlilik politikamız ile ilgili soru ve önerileriniz için dilediğiniz her zaman <strong>info@alazdevelopment.com</strong> üzerinden bizimle iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'kullanim-kosullari',
                'title' => 'Kullanım Koşulları',
                'type' => PageType::Legal,
                'last_updated_label' => '2 Aralık 2026',
                'show_in_footer' => true,
                'footer_group' => 'legal',
                'sort_order' => 2,
                'meta_title' => 'Kullanım Koşulları | Alaz Development',
                'meta_description' => 'Alaz Development web sitesi ve uygulamalarının genel kullanım koşulları.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development'ın alazdevelopment.com adresindeki web sitesini ("Site") ve Alaz Development tarafından geliştirilen mobil ve web uygulamalarını ("Uygulamalar") kullanımınıza ilişkin genel koşulları belirler. Site'yi ziyaret ederek veya Uygulamaları kullanarak bu koşulları kabul etmiş sayılırsınız. Koşulları kabul etmiyorsanız lütfen Site'yi ve Uygulamaları kullanmayınız.</p>

<h2>1. Kapsam</h2>
<p>Bu koşullar Site'nin ve tüm Uygulamaların ortak kurallarını içerir. Bir Uygulamanın kendine ait kullanım koşulları varsa (örneğin Dini Ajandam, Ebced Hesaplayıcı &amp; Uyum, Vinil Ustası veya Lahmacun Ustası), o Uygulama için önce kendi koşulları, bu metinde yer almayan konularda ise bu genel koşullar uygulanır.</p>

<h2>2. Site ve Uygulamaların Kullanımı</h2>
<p>Site'yi ve Uygulamaları kullanırken:</p>
<ul>
<li>Yürürlükteki mevzuata ve bu koşullara uygun davranmayı,</li>
<li>Site'nin veya Uygulamaların çalışmasını engelleyecek, sunuculara aşırı yük bindirecek ya da güvenliğini tehlikeye atacak girişimlerde bulunmamayı,</li>
<li>Yazılımları tersine mühendislik yoluyla çözmeye, kaynak koduna erişmeye veya izinsiz şekilde kopyalamaya çalışmamayı,</li>
<li>Başkalarının haklarını ihlal eden, yanıltıcı veya hukuka aykırı içerik paylaşmamayı</li>
</ul>
<p>kabul edersiniz.</p>

<h2>3. Fikri Mülkiyet Hakları</h2>
<p>Site'de ve Uygulamalarda yer alan "Alaz Development" adı, logo, tasarımlar, metinler, görseller, arayüzler ve kaynak kodları Alaz Development'a aittir veya Alaz Development tarafından lisanslı olarak kullanılmaktadır. Bu içerikler yazılı izin alınmadan kopyalanamaz, çoğaltılamaz, dağıtılamaz veya ticari amaçla kullanılamaz.</p>

<h2>4. Uygulama Mağazaları ve Üçüncü Taraf Bağlantılar</h2>
<p>Uygulamalar App Store ve Google Play üzerinden sunulur. Uygulamaları indirirken ve uygulama içi satın alma yaparken ilgili mağazanın kendi koşulları da geçerlidir. Site'de üçüncü taraf web sitelerine bağlantılar bulunabilir; bu sitelerin içeriğinden ve gizlilik uygulamalarından Alaz Development sorumlu değildir.</p>

<h2>5. Ücretli Hizmetler ve Paketler</h2>
<p>Klinik ve Petshop web paketleri gibi ücretli hizmetlerin kapsamı, teslim süresi, ücreti ve diğer şartları ilgili sayfada ve taraflar arasında yapılan sözleşmede ayrıca belirlenir. Bu genel koşullar, o sözleşmede düzenlenmeyen konularda tamamlayıcı olarak uygulanır.</p>

<h2>6. Kişisel Veriler</h2>
<p>Kişisel verilerinizin nasıl toplandığı ve kullanıldığı <a href="/gizlilik-sozlesmesi">Gizlilik Sözleşmesi</a>'nde ve <a href="/kvkk">KVKK Aydınlatma Metni</a>'nde açıklanmıştır. Site'yi ve Uygulamaları kullanmanız, bu metinlerde açıklanan işlemleri de kapsar.</p>

<h2>7. Sorumluluğun Sınırlandırılması</h2>
<p>Site ve Uygulamalar "olduğu gibi" sunulur. Alaz Development, hizmetlerin kesintisiz ve hatasız çalışması için makul özeni gösterir; ancak bunu garanti etmez. Yürürlükteki mevzuatın izin verdiği ölçüde, Site'nin veya Uygulamaların kullanımından ya da kullanılamamasından doğabilecek dolaylı zararlardan Alaz Development sorumlu tutulamaz. Tüketici mevzuatından doğan haklarınız saklıdır.</p>

<h2>8. Değişiklikler</h2>
<p>Alaz Development bu koşulları gerektiğinde güncelleyebilir. Güncel metin bu sayfada yayınlanır ve yayınlandığı tarihten itibaren geçerli olur. Değişiklikten sonra Site'yi veya Uygulamaları kullanmaya devam etmeniz, güncel koşulları kabul ettiğiniz anlamına gelir.</p>

<h2>9. Uygulanacak Hukuk</h2>
<p>Bu koşullar Türkiye Cumhuriyeti kanunlarına tabidir. Uyuşmazlıklarda Türkiye Cumhuriyeti mahkemeleri ve icra daireleri ile tüketici işlemlerinde Tüketici Hakem Heyetleri yetkilidir.</p>

<h2>10. İletişim</h2>
<p>Kullanım koşulları ile ilgili sorularınız için <strong>info@alazdevelopment.com</strong> adresi üzerinden bizimle iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'kvkk',
                'title' => 'KVKK Aydınlatma Metni',
                'type' => PageType::Legal,
                'last_updated_label' => '21 Aralık 2026',
                'show_in_footer' => true,
                'footer_group' => 'legal',
                'sort_order' => 3,
                'meta_title' => 'KVKK Aydınlatma Metni | Alaz Development',
                'meta_description' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında Alaz Development aydınlatma metni.',
                'content' => <<<'HTML'
<p>6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca, veri sorumlusu sıfatıyla <strong>Alaz Development</strong> tarafından kişisel verilerinizin hangi kapsamda işlenebileceği aşağıda açıklanmıştır.</p>

<h2>1. İşlenen Kişisel Veriler</h2>
<p>Web sitemizdeki iletişim ve teklif talep formları aracılığıyla tarafınızca paylaşılan ad-soyad, e-posta adresi, telefon numarası, kurum/işletme adı, talep detayları ile teknik güvenlik kayıtları (IP adresi, işlem tarihi) işlenmektedir.</p>

<h2>2. Kişisel Verilerin İşlenme Amaçları</h2>
<ul>
<li>İletişim, demo ve paket teklif taleplerinizin değerlendirilmesi ve size geri dönüş yapılması,</li>
<li>Hizmet süreçlerinin yürütülmesi ve sözleşme öncesi teklif hazırlığının yapılması,</li>
<li>Bilgi güvenliği süreçlerinin ve yasal yükümlülüklerin yerine getirilmesi.</li>
</ul>

<h2>3. Kişisel Verilerin Aktarılması</h2>
<p>Kişisel verileriniz üçüncü kişilere satılmaz. Yalnızca yasal yükümlülüklerin gerektirdiği hallerde yetkili kamu kurum ve kuruluşlarıyla veya teknik altyapı/e-posta servis sağlayıcılarıyla KVKK'nın 8. ve 9. maddelerine uygun olarak paylaşılabilir.</p>

<h2>4. Veri Toplamanın Yöntemi ve Hukuki Sebebi</h2>
<p>Verileriniz elektronik ortamda web sitemizdeki formlar üzerinden; KVKK m.5/2 (c) sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması ve (f) meşru menfaat hukuki sebeplerine dayanılarak toplanmaktadır.</p>

<h2>5. KVKK Kapsamındaki Haklarınız</h2>
<p>KVKK'nın 11. maddesi uyarınca kişisel verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme haklarına sahipsiniz. Taleplerinizi <strong>info@alazdevelopment.com</strong> adresine iletebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'dini-ajandam-gizlilik',
                'title' => 'Dini Ajandam - Gizlilik Sözleşmesi',
                'type' => PageType::AppLegal,
                'app_id' => $apps['dini-ajandam']->id ?? null,
                'last_updated_label' => '10 Nisan 2026',
                'meta_title' => 'Dini Ajandam - Gizlilik Sözleşmesi | Alaz Development',
                'meta_description' => 'Dini Ajandam uygulaması gizlilik politikası.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilmiş olan "Dini Ajandam" mobil uygulamasını ("Uygulama") kullanımınıza dair bilgilerin toplanması, kullanımı ve korunması koşullarını belirler. Kullanıcılarımızın gizliliğini en yüksek standartta korumayı taahhüt ediyoruz.</p>

<h2>1. Toplanan Veriler</h2>
<p>Dini Ajandam uygulamasını kullandığınızda, deneyiminizi iyileştirmek için aşağıdaki veriler toplanabilir:</p>
<ul>
<li>Uygulama içi kullanım istatistikleri ve hata raporları (Crash logları)</li>
<li>Cihaz bilgileri (İşletim sistemi versiyonu, cihaz modeli)</li>
<li>Eğer kullanıcı hesabı oluşturursanız, tarafınızca sağlanan temel hesap bilgileri</li>
</ul>

<h2>2. Verilerin Kullanım Amacı</h2>
<p>Topladığımız bilgiler aşağıdaki amaçlarla kullanılmaktadır:</p>
<ul>
<li>Uygulamanın performansını ve stabilitesini iyileştirmek</li>
<li>Olası teknik sorunları hızlıca tespit edip çözmek</li>
<li>Kullanıcı deneyimini geliştirecek yeni özellikler planlamak</li>
</ul>

<h2>3. Üçüncü Parti Hizmetler</h2>
<p>Dini Ajandam uygulamasında Google Analytics, Firebase gibi analiz ve çökme raporlama araçları kullanılabilir. Bu araçlar anonim veriler toplar. Kişisel verileriniz kesinlikle reklam amaçlı üçüncü şahıslarla satılmaz veya paylaşılmaz.</p>

<h2>4. Veri Güvenliği</h2>
<p>Sistemlerimizde saklanan veriler modern güvenlik standartlarına uygun olarak korunmaktadır. Veri aktarımları güvenli bağlantılar (HTTPS) üzerinden gerçekleştirilmektedir.</p>

<h2>5. İletişim</h2>
<p>Gizlilik politikamız ile ilgili soru ve önerileriniz için dilediğiniz her zaman <strong>info@alazdevelopment.com</strong> üzerinden bizimle iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'dini-ajandam-kosullar',
                'title' => 'Dini Ajandam - Kullanım Koşulları',
                'type' => PageType::AppLegal,
                'app_id' => $apps['dini-ajandam']->id ?? null,
                'last_updated_label' => '10 Nisan 2026',
                'meta_title' => 'Dini Ajandam - Kullanım Koşulları | Alaz Development',
                'meta_description' => 'Dini Ajandam uygulaması kullanım koşulları.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilen "Dini Ajandam" adlı mobil uygulamayı ("Uygulama") cihazınıza yükleyerek ve kullanarak kabul etmiş olduğunuz kullanım koşullarını içermektedir. Lütfen uygulamayı kullanmaya başlamadan önce bu koşulları dikkatlice okuyunuz.</p>

<h2>1. Kabul Beyanı</h2>
<p>Dini Ajandam uygulamasını indirdiğiniz, kurduğunuz ve kullandığınız andan itibaren bu metinde belirtilen tüm şartları okumuş, anlamış ve kabul etmiş sayılırsınız. Eğer bu koşulların herhangi birini kabul etmiyorsanız, uygulamayı kullanmamalısınız.</p>

<h2>2. Uygulama Kullanımı</h2>
<p>Uygulama, temel olarak dini ibadetlerinizin takibini yapabilmeniz için tasarlanmış bir araçtır. Uygulamayı kullanırken:</p>
<ul>
<li>Uygulamayı yasa dışı veya yetkisiz bir amaç için kullanamazsınız.</li>
<li>Uygulamanın çalışmasını aksatacak, sunuculara aşırı yük bindirecek eylemlerde bulunamazsınız.</li>
<li>Tersine mühendislik (reverse engineering) yapamaz, kaynak kodlarına erişme girişiminde bulunamazsınız.</li>
</ul>

<h2>3. Fikri Mülkiyet Hakları</h2>
<p>Uygulamanın tüm marka hakları, tasarımı, kaynak kodları, grafikleri ve arayüzü Alaz Development'a aittir. Uygulama içeriklerinin yazılı izin olmadan kopyalanması, dağıtılması veya üzerinde değişiklik yapılması yasaktır.</p>

<h2>4. Sorumluluk Reddi</h2>
<p>Dini Ajandam uygulamasının kullanımından doğabilecek her türlü doğrudan veya dolaylı zarar kullanıcının kendi sorumluluğundadır. Uygulamanın kesintisiz, hatasız çalışacağı veya verilerin tamamen korunacağı konusunda hiçbir garanti verilmemektedir.</p>

<h2>5. Değişiklikler</h2>
<p>Alaz Development, bu Kullanım Koşulları metninde önceden haber vermeksizin değişiklik yapma hakkını saklı tutar. Değişiklik yapıldığı takdirde, güncel metin uygulamada veya web sitesinde yayınlanacak ve kullanımınız ile birlikte geçerli olmaya başlayacaktır.</p>

<h2>6. İletişim</h2>
<p>Kullanım koşulları ile ilgili sorularınız için bizimle her zaman <strong>info@alazdevelopment.com</strong> adresi üzerinden iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'ebced-hesaplayici-gizlilik',
                'title' => 'Ebced Hesaplayıcı & Uyum - Gizlilik Sözleşmesi',
                'type' => PageType::AppLegal,
                'app_id' => $apps['ebced']->id ?? null,
                'last_updated_label' => '10 Nisan 2026',
                'meta_title' => 'Ebced Hesaplayıcı & Uyum - Gizlilik Sözleşmesi | Alaz Development',
                'meta_description' => 'Ebced Hesaplayıcı & Uyum uygulaması gizlilik politikası.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilmiş olan "Ebced Hesaplayıcı &amp; Uyum" mobil uygulamasını ("Uygulama") kullanımınıza dair bilgilerin toplanması, kullanımı ve korunması koşullarını belirler. Kullanıcılarımızın gizliliğini en yüksek standartta korumayı taahhüt ediyoruz.</p>

<h2>1. Toplanan Veriler</h2>
<p>Ebced Hesaplayıcı &amp; Uyum uygulamasını kullandığınızda, deneyiminizi iyileştirmek için aşağıdaki veriler toplanabilir:</p>
<ul>
<li>Uygulama içi kullanım istatistikleri ve hata raporları (Crash logları)</li>
<li>Cihaz bilgileri (İşletim sistemi versiyonu, cihaz modeli)</li>
</ul>

<h2>2. Verilerin Kullanım Amacı</h2>
<p>Topladığımız bilgiler aşağıdaki amaçlarla kullanılmaktadır:</p>
<ul>
<li>Uygulamanın performansını ve stabilitesini iyileştirmek</li>
<li>Olası teknik sorunları hızlıca tespit edip çözmek</li>
<li>Kullanıcı deneyimini geliştirecek yeni özellikler planlamak</li>
</ul>

<h2>3. Üçüncü Parti Hizmetler</h2>
<p>Ebced Hesaplayıcı &amp; Uyum uygulamasında Google Analytics, Firebase gibi analiz ve çökme raporlama araçları kullanılabilir. Bu araçlar anonim veriler toplar. Kişisel verileriniz kesinlikle reklam amaçlı üçüncü şahıslarla satılmaz veya paylaşılmaz.</p>

<h2>4. Veri Güvenliği</h2>
<p>Sistemlerimizde saklanan veriler modern güvenlik standartlarına uygun olarak korunmaktadır. Veri aktarımları güvenli bağlantılar (HTTPS) üzerinden gerçekleştirilmektedir.</p>

<h2>5. İletişim</h2>
<p>Gizlilik politikamız ile ilgili soru ve önerileriniz için dilediğiniz her zaman <strong>info@alazdevelopment.com</strong> üzerinden bizimle iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'ebced-hesaplayici-kosullar',
                'title' => 'Ebced Hesaplayıcı & Uyum - Kullanım Koşulları',
                'type' => PageType::AppLegal,
                'app_id' => $apps['ebced']->id ?? null,
                'last_updated_label' => '10 Nisan 2026',
                'meta_title' => 'Ebced Hesaplayıcı & Uyum - Kullanım Koşulları | Alaz Development',
                'meta_description' => 'Ebced Hesaplayıcı & Uyum uygulaması kullanım koşulları.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilen "Ebced Hesaplayıcı &amp; Uyum" adlı mobil uygulamayı ("Uygulama") cihazınıza yükleyerek ve kullanarak kabul etmiş olduğunuz kullanım koşullarını içermektedir. Lütfen uygulamayı kullanmaya başlamadan önce bu koşulları dikkatlice okuyunuz.</p>

<h2>1. Kabul Beyanı</h2>
<p>Ebced Hesaplayıcı &amp; Uyum uygulamasını indirdiğiniz, kurduğunuz ve kullandığınız andan itibaren bu metinde belirtilen tüm şartları okumuş, anlamış ve kabul etmiş sayılırsınız. Eğer bu koşulların herhangi birini kabul etmiyorsanız, uygulamayı kullanmamalısınız.</p>

<h2>2. Uygulama Kullanımı</h2>
<p>Uygulama, temel olarak isim ve eş uyumu hesaplaması yapabilmeniz için tasarlanmış bir araçtır. Uygulamayı kullanırken:</p>
<ul>
<li>Uygulamayı yasa dışı veya yetkisiz bir amaç için kullanamazsınız.</li>
<li>Uygulamanın çalışmasını aksatacak, sunuculara aşırı yük bindirecek eylemlerde bulunamazsınız.</li>
<li>Tersine mühendislik (reverse engineering) yapamaz, kaynak kodlarına erişme girişiminde bulunamazsınız.</li>
</ul>

<h2>3. Fikri Mülkiyet Hakları</h2>
<p>Uygulamanın tüm marka hakları, tasarımı, kaynak kodları, grafikleri ve arayüzü Alaz Development'a aittir. Uygulama içeriklerinin yazılı izin olmadan kopyalanması, dağıtılması veya üzerinde değişiklik yapılması yasaktır.</p>

<h2>4. Sorumluluk Reddi</h2>
<p>Ebced Hesaplayıcı &amp; Uyum uygulamasının kullanımından doğabilecek her türlü doğrudan veya dolaylı zarar kullanıcının kendi sorumluluğundadır. Uygulamanın kesintisiz, hatasız çalışacağı veya verilerin tamamen korunacağı konusunda hiçbir garanti verilmemektedir.</p>

<h2>5. Değişiklikler</h2>
<p>Alaz Development, bu Kullanım Koşulları metninde önceden haber vermeksizin değişiklik yapma hakkını saklı tutar. Değişiklik yapıldığı takdirde, güncel metin uygulamada veya web sitesinde yayınlanacak ve kullanımınız ile birlikte geçerli olmaya başlayacaktır.</p>

<h2>6. İletişim</h2>
<p>Kullanım koşulları ile ilgili sorularınız için bizimle her zaman <strong>info@alazdevelopment.com</strong> adresi üzerinden iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'vinil-ustasi-gizlilik',
                'title' => 'Vinil Ustası - Gizlilik Sözleşmesi',
                'type' => PageType::AppLegal,
                'app_id' => $apps['vinil-ustasi']->id ?? null,
                'last_updated_label' => '10 Aralık 2026',
                'meta_title' => 'Vinil Ustası - Gizlilik Sözleşmesi | Alaz Development',
                'meta_description' => 'Vinil Ustası mobil oyunu gizlilik politikası.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilmiş olan "Vinil Ustası" mobil oyununu ("Oyun") kullanımınıza dair bilgilerin toplanması, kullanımı ve korunması koşullarını belirler. Oyuncularımızın gizliliğini en yüksek standartta korumayı taahhüt ediyoruz.</p>

<h2>1. Toplanan Veriler</h2>
<p>Vinil Ustası oyununu oynadığınızda, oyun deneyiminizi ve performansı iyileştirmek için aşağıdaki veriler toplanabilir:</p>
<ul>
<li>Oyun içi kullanım istatistikleri, oturum bilgileri ve hata raporları (Crash logları)</li>
<li>Cihaz bilgileri (İşletim sistemi sürümü, cihaz modeli, dil ve ekran bilgileri)</li>
<li>Oyun ilerlemesi, skor ve ayarlar (öncelikli olarak cihazınızda yerel olarak saklanır)</li>
<li>Reklam gösterilmesi halinde, reklam hizmet sağlayıcıları tarafından anonimleştirilmiş reklam kimliği (Advertising ID) ve etkileşim verileri</li>
</ul>

<h2>2. Verilerin Kullanım Amacı</h2>
<p>Toplanan bilgiler aşağıdaki amaçlarla kullanılmaktadır:</p>
<ul>
<li>Oyunun performansını, akıcılığını ve stabilitesini iyileştirmek</li>
<li>Olası teknik hataları ve çökmeleri hızlıca tespit edip gidermek</li>
<li>Oynanışı ve kullanıcı deneyimini geliştirecek yeni özellikler ile güncellemeler planlamak</li>
<li>Oyunun ücretsiz sunulabilmesi amacıyla uygun reklam gösterimi sağlamak</li>
</ul>

<h2>3. Üçüncü Parti Hizmetler</h2>
<p>Vinil Ustası oyununda Google Analytics, Firebase, Google Play Hizmetleri ve Google AdMob gibi üçüncü parti analiz, çökme raporlama ve reklam araçları kullanılabilir. Bu hizmetler kendi gizlilik politikalarına tabidir ve verileri anonim veya toplu olarak işler. Kişisel verileriniz Alaz Development tarafından üçüncü şahıslara satılmaz.</p>

<h2>4. Çocukların Gizliliği</h2>
<p>Oyunumuz bilerek 13 yaşından küçük çocuklardan kişisel olarak tanımlanabilir bilgi toplamaz. Böyle bir bilginin istemeden toplandığını fark ederseniz, verinin derhal silinmesi için bizimle iletişime geçebilirsiniz.</p>

<h2>5. Veri Güvenliği</h2>
<p>Sistemlerimizde işlenen veriler modern güvenlik standartlarına uygun olarak korunmaktadır. Veri aktarımları güvenli bağlantılar (HTTPS) üzerinden gerçekleştirilmektedir.</p>

<h2>6. İletişim</h2>
<p>Gizlilik politikamız ile ilgili soru ve önerileriniz için dilediğiniz her zaman <strong>info@alazdevelopment.com</strong> üzerinden bizimle iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'vinil-ustasi-kosullar',
                'title' => 'Vinil Ustası - Kullanım Koşulları',
                'type' => PageType::AppLegal,
                'app_id' => $apps['vinil-ustasi']->id ?? null,
                'last_updated_label' => '10 Aralık 2026',
                'meta_title' => 'Vinil Ustası - Kullanım Koşulları | Alaz Development',
                'meta_description' => 'Vinil Ustası mobil oyunu kullanım koşulları.',
                'content' => <<<'HTML'
<p>Bu metin, Alaz Development tarafından geliştirilen "Vinil Ustası" adlı mobil oyunu ("Oyun") cihazınıza yükleyerek ve oynayarak kabul etmiş olduğunuz kullanım koşullarını içermektedir. Lütfen oyunu oynamaya başlamadan önce bu koşulları dikkatlice okuyunuz.</p>

<h2>1. Kabul Beyanı</h2>
<p>Vinil Ustası oyununu indirdiğiniz, kurduğunuz ve oynadığınız andan itibaren bu metinde belirtilen tüm şartları okumuş, anlamış ve kabul etmiş sayılırsınız. Eğer bu koşulların herhangi birini kabul etmiyorsanız, oyunu kullanmamalısınız.</p>

<h2>2. Oyunun Kullanımı</h2>
<p>Vinil Ustası, eğlence amaçlı tasarlanmış bir mobil oyundur. Oyunu kullanırken:</p>
<ul>
<li>Oyunu yasa dışı veya yetkisiz bir amaç için kullanamazsınız.</li>
<li>Oyun mekaniklerini bozacak hile, bot, otomasyon veya üçüncü parti müdahale araçları kullanamazsınız.</li>
<li>Oyunun çalışmasını aksatacak, sunuculara aşırı yük bindirecek eylemlerde bulunamazsınız.</li>
<li>Tersine mühendislik (reverse engineering) yapamaz, kaynak kodlarına erişme girişiminde bulunamazsınız.</li>
</ul>

<h2>3. Fikri Mülkiyet Hakları</h2>
<p>Oyunun tüm marka hakları, tasarımı, oyun içi görselleri, ses efektleri, müzikleri, kaynak kodları ve arayüzü Alaz Development'a aittir. Oyun içeriklerinin yazılı izin olmadan kopyalanması, dağıtılması veya üzerinde değişiklik yapılması yasaktır.</p>

<h2>4. Sorumluluk Reddi</h2>
<p>Vinil Ustası oyununun kullanımından doğabilecek her türlü doğrudan veya dolaylı zarar kullanıcının kendi sorumluluğundadır. Oyunun kesintisiz, hatasız çalışacağı veya cihazda tutulan oyun verilerinin (ilerleme, skor vb.) her koşulda korunacağı konusunda hiçbir garanti verilmemektedir.</p>

<h2>5. Değişiklikler</h2>
<p>Alaz Development, bu Kullanım Koşulları metninde ve oyun içi içerik, kural veya özelliklerde önceden haber vermeksizin değişiklik yapma hakkını saklı tutar. Değişiklik yapıldığı takdirde, güncel metin oyunda veya web sitesinde yayınlanacak ve kullanımınız ile birlikte geçerli olmaya başlayacaktır.</p>

<h2>6. İletişim</h2>
<p>Kullanım koşulları ile ilgili sorularınız için bizimle her zaman <strong>info@alazdevelopment.com</strong> adresi üzerinden iletişime geçebilirsiniz.</p>
HTML,
            ],
            [
                'slug' => 'lahmacun-ustasi-gizlilik',
                'title' => 'Lahmacun Ustası - Gizlilik Sözleşmesi',
                'type' => PageType::AppLegal,
                'app_id' => $apps['lahmacun-ustasi']->id ?? null,
                'last_updated_label' => '15 Aralık 2026',
                'meta_title' => 'Lahmacun Ustası - Gizlilik Sözleşmesi | Alaz Development',
                'meta_description' => 'Lahmacun Ustası mobil oyunu gizlilik politikası.',
                'content' => <<<'HTML'
<p>Bu politika, Android ve iOS için yayımlanan <strong>Lahmacun Ustası</strong> oyununun hangi verileri neden işlediğini anlatır. Oyun ad, e-posta, telefon numarası, konum, kişiler veya fotoğraf <strong>istemez ve toplamaz</strong>.</p>

<h2>1. Topladığımız veriler</h2>
<ul>
<li><strong>Anonim oyuncu kimliği.</strong> Oyun ilk açılışta Google Firebase Authentication ile rastgele, isimsiz bir kimlik oluşturur. Bu kimlik sizi tanımlamaz; yalnızca elmas bakiyenizi ve satın aldığınız hakları sunucuda tutmak için kullanılır.</li>
<li><strong>Oyun ilerlemesi.</strong> Seviyeler, yıldızlar, yükseltmeler ve ayarlar cihazınızda şifreli olarak saklanır. Bulut yedeğinin bir kopyası anonim kimliğinize bağlı olarak sunucuya gönderilir.</li>
<li><strong>Elmas ve ödül kayıtları.</strong> Kazanılan ve harcanan elmaslar, günlük ödüller ve hile önleme için tutulan sayaçlar.</li>
<li><strong>Satın alma bilgileri.</strong> Uygulama içi satın almada Google Play veya App Store'un verdiği sipariş numarası, ürün kimliği, satın alma zamanı ve satın alma belirtecinin özeti (hash). Ödeme kartı bilgilerinizi <strong>hiçbir zaman görmeyiz</strong>; ödemeyi Google veya Apple işler.</li>
<li><strong>Reklam verileri.</strong> Reklamlar Google AdMob ile gösterilir. AdMob cihazın reklam kimliğini, IP adresini ve reklam etkileşimlerini kendi politikasına göre işleyebilir. Avrupa Ekonomik Alanı, Birleşik Krallık ve İsviçre'de reklam göstermeden önce Google'ın onay formu (UMP) ile izniniz istenir; tercihinizi oyunda <em>Ayarlar → Reklam Tercihleri</em> bölümünden değiştirebilirsiniz.</li>
</ul>

<h2>2. Verileri neden kullanıyoruz</h2>
<ul>
<li>Oyunu çalıştırmak, ilerlemenizi kaydetmek ve buluttan geri yüklemek.</li>
<li>Satın aldıklarınızı doğrulamak, teslim etmek, geri yüklemek ve iade edilen satın almaları geri almak.</li>
<li>Elmasların ve ödüllerin hileyle çoğaltılmasını önlemek.</li>
<li>Ödüllü ve geçiş reklamlarını göstermek.</li>
</ul>
<p>Verilerinizi satmayız ve reklam amacıyla kendimiz profil çıkarmayız.</p>

<h2>3. Üçüncü taraf hizmetler</h2>
<ul>
<li>Google Firebase (kimlik doğrulama, veritabanı, sunucu işlevleri; Avrupa bölgesi): <a href="https://firebase.google.com/support/privacy">firebase.google.com/support/privacy</a></li>
<li>Google AdMob: <a href="https://policies.google.com/technologies/ads">policies.google.com/technologies/ads</a></li>
<li>Google Play Faturalandırma: <a href="https://policies.google.com/privacy">policies.google.com/privacy</a></li>
<li>Apple App Store (iOS): <a href="https://www.apple.com/legal/privacy/">apple.com/legal/privacy</a></li>
</ul>

<h2>4. Saklama ve silme</h2>
<p>Oyunda <em>Ayarlar → Verilerimi sil</em> seçeneği anonim hesabınızı, bulut yedeğinizi, elmas ve ödül kayıtlarınızı sunucudan siler. Vergi ve iade yükümlülükleri nedeniyle satın alma kayıtları silinmez, ancak hesabınızla bağlantısı kaldırılır. Oyunu kaldırmak cihazdaki kaydı da siler. Silme işlemi geri alınamaz.</p>

<h2>5. Çocuklar</h2>
<p>Oyun bilerek 13 yaşından küçük çocuklardan kişisel veri toplamaz. Çocuklara yönelik modda reklamlar kişiselleştirilmez.</p>

<h2>6. Haklarınız</h2>
<p>KVKK, GDPR ve benzeri düzenlemeler kapsamında verilerinize erişme, düzeltme, silme ve itiraz haklarınız vardır. Silme hakkını oyundaki düğmeyle hemen kullanabilirsiniz; diğer talepler için bize yazın.</p>

<h2>7. İletişim</h2>
<p>Alaz Development · <a href="mailto:info@alazdevelopment.com">info@alazdevelopment.com</a></p>
<p>Bu politika değişirse güncel sürüm bu sayfada yayımlanır.</p>

<hr>

<h2>Privacy Policy (English)</h2>
<p class="meta">Last updated: December 15, 2026 · Developer: Alaz Development</p>

<p>This policy explains what data the game <strong>Lahmacun Ustası</strong> (Android and iOS) processes and why. The game does <strong>not</strong> ask for or collect your name, email, phone number, location, contacts or photos.</p>

<h3>1. Data we collect</h3>
<ul>
<li><strong>Anonymous player ID.</strong> On first launch the game creates a random, nameless ID with Google Firebase Authentication. It does not identify you; it is only used to keep your gem balance and purchased entitlements on our server.</li>
<li><strong>Game progress.</strong> Levels, stars, upgrades and settings are stored encrypted on your device. A cloud backup copy is sent to the server, linked to your anonymous ID.</li>
<li><strong>Gem and reward records.</strong> Gems earned and spent, daily rewards and anti-cheat counters.</li>
<li><strong>Purchase data.</strong> For in-app purchases: the order number, product ID, purchase time and a hash of the purchase token issued by Google Play or the App Store. We <strong>never</strong> see your payment card details; payments are handled by Google or Apple.</li>
<li><strong>Advertising data.</strong> Ads are served by Google AdMob, which may process the device advertising ID, IP address and ad interactions under its own policy. In the EEA, UK and Switzerland your consent is requested with Google's consent form (UMP) before ads are shown; you can change it in <em>Settings → Ad Preferences</em>.</li>
</ul>

<h3>2. Why we use it</h3>
<ul>
<li>To run the game, save your progress and restore it from the cloud.</li>
<li>To verify, deliver and restore purchases, and to revoke refunded ones.</li>
<li>To prevent cheating with gems and rewards.</li>
<li>To show rewarded and interstitial ads.</li>
</ul>
<p>We do not sell your data and we do not build advertising profiles ourselves.</p>

<h3>3. Third-party services</h3>
<ul>
<li>Google Firebase (authentication, database, server functions; EU region): <a href="https://firebase.google.com/support/privacy">firebase.google.com/support/privacy</a></li>
<li>Google AdMob: <a href="https://policies.google.com/technologies/ads">policies.google.com/technologies/ads</a></li>
<li>Google Play Billing: <a href="https://policies.google.com/privacy">policies.google.com/privacy</a></li>
<li>Apple App Store (iOS): <a href="https://www.apple.com/legal/privacy/">apple.com/legal/privacy</a></li>
</ul>

<h3>4. Retention and deletion</h3>
<p><em>Settings → Delete my data</em> in the game deletes your anonymous account, cloud save, gem and reward records from the server. Purchase records are kept for tax and refund obligations but are unlinked from your account. Uninstalling the game removes the on-device save. Deletion cannot be undone.</p>

<h3>5. Children</h3>
<p>The game does not knowingly collect personal data from children under 13. In child-directed mode ads are not personalised.</p>

<h3>6. Your rights</h3>
<p>Under GDPR, KVKK and similar laws you may access, correct, delete or object to the processing of your data. You can delete your data at any time with the in-game button; for other requests, contact us.</p>

<h3>7. Contact</h3>
<p>Alaz Development · <a href="mailto:info@alazdevelopment.com">info@alazdevelopment.com</a></p>
<p>If this policy changes, the current version will be published on this page.</p>
HTML,
            ],
            [
                'slug' => 'lahmacun-ustasi-kosullar',
                'title' => 'Lahmacun Ustası - Kullanım Koşulları',
                'type' => PageType::AppLegal,
                'app_id' => $apps['lahmacun-ustasi']->id ?? null,
                'last_updated_label' => '15 Aralık 2026',
                'meta_title' => 'Lahmacun Ustası - Kullanım Koşulları | Alaz Development',
                'meta_description' => 'Lahmacun Ustası mobil oyunu kullanım koşulları.',
                'content' => <<<'HTML'
<p><strong>Lahmacun Ustası</strong> oyununu indirerek veya oynayarak bu şartları kabul etmiş olursunuz. Kabul etmiyorsanız oyunu kullanmayın.</p>

<h2>1. Lisans</h2>
<p>Size oyunu kişisel ve ticari olmayan amaçla, kendi cihazlarınızda oynamak için devredilemez ve münhasır olmayan bir lisans veriyoruz. Oyunun kodu, görselleri, sesleri ve metinleri Alaz Development'a veya lisans verenlerine aittir.</p>

<h2>2. Sanal para ve öğeler</h2>
<p>Lira (₺), elmas ve oyun içi öğeler yalnızca oyun içinde kullanılabilen sanal içeriklerdir; gerçek paraya çevrilemez, devredilemez ve iade edilemez (yürürlükteki tüketici mevzuatının zorunlu kıldığı durumlar hariç). Elmas bakiyesi ve satın alınan haklar sunucumuzda tutulur; hile, hata istismarı veya iade edilen bir ödeme ile elde edilenleri kaldırma hakkımız saklıdır.</p>

<h2>3. Uygulama içi satın almalar</h2>
<p>Satın almalar Google Play veya App Store üzerinden yapılır ve onların ödeme ve iade kurallarına tabidir. Fiyatlar mağazada yerel para biriminizle gösterilir. Satın aldığınız tüketilemez ürünleri ve abonelikleri oyunda <em>Ayarlar → Satın alımları geri yükle</em> ile yeni bir cihaza taşıyabilirsiniz; elmas paketleri tüketilebilir ürün olduğu için geri yüklenmez.</p>

<h2>4. Usta Kartı aboneliği</h2>
<p>Usta Kartı aylık otomatik yenilenen bir aboneliktir. Siz iptal edene kadar her dönem sonunda mağaza hesabınızdan ücret alınır. Aboneliği Google Play'de <em>Ödemeler ve abonelikler</em>, iOS'ta <em>Ayarlar → Apple Kimliği → Abonelikler</em> bölümünden istediğiniz zaman iptal edebilirsiniz; iptal, içinde bulunulan dönemin sonunda geçerli olur.</p>

<h2>5. Reklamlar</h2>
<p>Oyunda Google AdMob reklamları bulunur. Ödüllü reklamlar isteğe bağlıdır; ödül yalnızca reklam sonuna kadar izlendiğinde verilir. Reklamları Kaldır satın alımı zorunlu geçiş reklamlarını kaldırır.</p>

<h2>6. Kurallar</h2>
<p>Oyunu değiştirmek, hile yazılımı kullanmak, sunucuya sahte istek göndermek veya diğer oyuncuların deneyimini bozmak yasaktır. Bu durumda hesabınızı veya haklarınızı askıya alabiliriz.</p>

<h2>7. Hizmetin sürekliliği ve sorumluluk</h2>
<p>Oyun "olduğu gibi" sunulur. Kesintisiz veya hatasız çalışacağını garanti etmeyiz; özellikleri değiştirebilir veya hizmeti makul bir süre önceden duyurarak sonlandırabiliriz. Yasanın izin verdiği ölçüde, oyunun kullanımından doğan dolaylı zararlardan sorumlu değiliz.</p>

<h2>8. Gizlilik</h2>
<p>Verilerinizin nasıl işlendiği <a href="/lahmacun-ustasi-gizlilik">Gizlilik Politikası</a>'nda anlatılır.</p>

<h2>9. Uygulanacak hukuk ve iletişim</h2>
<p>Bu şartlar Türkiye Cumhuriyeti hukukuna tabidir; tüketici olarak bulunduğunuz ülkenin size tanıdığı zorunlu haklar saklıdır. Sorularınız için: <a href="mailto:info@alazdevelopment.com">info@alazdevelopment.com</a></p>

<hr>

<h2>Terms of Use (English)</h2>
<p class="meta">Last updated: December 15, 2026 · Developer: Alaz Development</p>

<p>By downloading or playing <strong>Lahmacun Ustası</strong> you agree to these terms. If you do not agree, do not use the game.</p>

<h3>1. Licence</h3>
<p>We grant you a personal, non-commercial, non-transferable and non-exclusive licence to play the game on your own devices. The game's code, art, audio and text belong to Alaz Development or its licensors.</p>

<h3>2. Virtual currency and items</h3>
<p>Lira (₺), gems and in-game items are virtual content usable only inside the game; they cannot be exchanged for real money, transferred or refunded (except where mandatory consumer law requires). Gem balances and purchased entitlements are kept on our server; we may remove anything obtained through cheating, exploiting bugs or a refunded payment.</p>

<h3>3. In-app purchases</h3>
<p>Purchases are made through Google Play or the App Store and are subject to their payment and refund rules. Prices are shown in your local currency in the store. Non-consumable products and subscriptions can be moved to a new device with <em>Settings → Restore purchases</em>; gem packs are consumable and are not restored.</p>

<h3>4. Master Pass subscription</h3>
<p>The Master Pass (Usta Kartı) is a monthly auto-renewing subscription. Your store account is charged at the end of each period until you cancel. You can cancel at any time in Google Play under <em>Payments &amp; subscriptions</em>, or on iOS under <em>Settings → Apple ID → Subscriptions</em>; cancellation takes effect at the end of the current period.</p>

<h3>5. Advertising</h3>
<p>The game shows Google AdMob ads. Rewarded ads are optional and the reward is given only when the ad is watched to the end. The Remove Ads purchase removes mandatory interstitial ads.</p>

<h3>6. Rules</h3>
<p>Modifying the game, using cheat software, sending forged requests to the server or disrupting other players is not allowed. We may suspend your account or entitlements in that case.</p>

<h3>7. Availability and liability</h3>
<p>The game is provided "as is". We do not guarantee uninterrupted or error-free operation; we may change features or end the service with reasonable prior notice. To the extent permitted by law, we are not liable for indirect damages arising from use of the game.</p>

<h3>8. Privacy</h3>
<p>How your data is processed is described in the <a href="/lahmacun-ustasi-gizlilik">Privacy Policy</a>.</p>

<h3>9. Governing law and contact</h3>
<p>These terms are governed by the laws of the Republic of Türkiye, without prejudice to mandatory consumer rights in your country. Questions: <a href="mailto:info@alazdevelopment.com">info@alazdevelopment.com</a></p>
HTML,
            ],
        ];

        foreach ($pages as $data) {
            Page::query()->firstOrCreate(
                ['slug' => $data['slug']],
                array_merge([
                    'show_in_header' => false,
                    'show_in_footer' => false,
                    'footer_group' => 'pages',
                    'is_published' => true,
                    'sort_order' => 10,
                ], $data),
            );
        }
    }

    private function seedBlogCategories(): void
    {
        $categories = [
            ['slug' => 'duyurular', 'name' => 'Duyurular', 'description' => 'Alaz Development ürün ve sürüm duyuruları.', 'sort_order' => 1],
            ['slug' => 'mobil-uygulamalar', 'name' => 'Mobil Uygulamalar', 'description' => 'iOS ve Android uygulamalarımız hakkında yazılar.', 'sort_order' => 2],
            ['slug' => 'web-paketleri', 'name' => 'Web Paketleri', 'description' => 'Klinik ve Petshop web çözümleri hakkında rehberler.', 'sort_order' => 3],
        ];

        foreach ($categories as $cat) {
            PostCategory::query()->firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'group' => FaqGroup::Klinik,
                'question' => 'Aylık SaaS veya komisyon ücreti ödeyecek miyim?',
                'answer' => 'Hayır. Klinik paketlerimizde aylık SaaS kirası veya randevu başına komisyon yoktur. Sistem kendi alan adınız ve kendi veritabanınız üzerinde bağımsız olarak çalışır.',
                'sort_order' => 1,
            ],
            [
                'group' => FaqGroup::Klinik,
                'question' => 'Başlangıç paketinden Profesyonel veya Premium pakete sonradan geçebilir miyim?',
                'answer' => 'Evet. Kliniğiniz büyüdükçe veri kaybı yaşamadan tek tıkla üst pakete geçiş yapabilirsiniz.',
                'sort_order' => 2,
            ],
            [
                'group' => FaqGroup::Klinik,
                'question' => 'Seans notlarına yönetici veya Alaz Development erişebilir mi?',
                'answer' => 'Hayır. Profesyonel ve Premium paketlerde seans notları her uzmana özel anahtar ile şifrelenir; yönetici dahil başka hiç kimse okuyamaz.',
                'sort_order' => 3,
            ],
            [
                'group' => FaqGroup::Petshop,
                'question' => 'Petshop web sitem kaç günde teslim edilir?',
                'answer' => 'Bilgi ve görsellerin iletilmesinin ardından Standart Vitrin ve Petshop CMS paketlerimiz 10 iş günü içinde anahtar teslim yayına alınır.',
                'sort_order' => 1,
            ],
            [
                'group' => FaqGroup::Petshop,
                'question' => 'Güncelleme lisansını 1. yılın sonunda yenilemezsem sitem kapanır mı?',
                'answer' => 'Kesinlikle hayır. Güncelleme lisansı tamamen isteğe bağlıdır; yenilenmese bile siteniz ve yönetim paneliniz mevcut haliyle ömür boyu çalışmaya devam eder.',
                'sort_order' => 2,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->firstOrCreate(
                ['group' => $faq['group']->value, 'question' => $faq['question']],
                array_merge($faq, ['is_active' => true]),
            );
        }
    }
}
