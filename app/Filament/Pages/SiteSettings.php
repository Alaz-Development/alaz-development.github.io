<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\File;
use UnitEnum;

class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Site, İletişim & SEO Ayarları';

    protected static ?string $title = 'Site, İletişim & SEO Ayarları';

    protected static ?string $slug = 'site-settings';

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $all = SiteSetting::allCached();

        $appAds = File::exists(public_path('app-ads.txt'))
            ? File::get(public_path('app-ads.txt'))
            : ($all['app_ads_txt'] ?? '');

        $this->form->fill([
            'site_name' => $all['site_name'] ?? 'Alaz Development',
            'hero_title' => $all['hero_title'] ?? 'Hayatı biraz kolaylaştıran uygulamalar.',
            'hero_lead' => $all['hero_lead'] ?? '',
            'footer_text' => $all['footer_text'] ?? '',
            'copyright_text' => $all['copyright_text'] ?? '© 2026 Alaz Development. Tüm hakları saklıdır.',

            'contact_email' => $all['contact_email'] ?? 'info@alazdevelopment.com',
            'contact_phone' => $all['contact_phone'] ?? '',
            'contact_address' => $all['contact_address'] ?? '',
            'working_hours' => $all['working_hours'] ?? '',
            'notification_email' => $all['notification_email'] ?? 'info@alazdevelopment.com',
            'send_email_notifications' => (bool) ($all['send_email_notifications'] ?? true),
            'social_links' => is_array($all['social_links'] ?? null) ? $all['social_links'] : [],

            'promo_enabled' => (bool) ($all['promo_enabled'] ?? true),
            'promo_badge' => $all['promo_badge'] ?? '%25 İndirim',
            'promo_text' => $all['promo_text'] ?? 'Lansmana Özel %25 İndirim',
            'promo_quota' => $all['promo_quota'] ?? '(Sınırlı Kontenjan)',
            'promo_cta_text' => $all['promo_cta_text'] ?? 'Teklif alın →',

            'meta_title_suffix' => $all['meta_title_suffix'] ?? 'Alaz Development',
            'default_meta_description' => $all['default_meta_description'] ?? '',
            'google_analytics_id' => $all['google_analytics_id'] ?? '',
            'gtm_id' => $all['gtm_id'] ?? '',
            'meta_pixel_id' => $all['meta_pixel_id'] ?? '',
            'google_site_verification' => $all['google_site_verification'] ?? '',
            'organization_json_ld' => is_array($all['organization_json_ld'] ?? null)
                ? json_encode($all['organization_json_ld'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : (string) ($all['organization_json_ld'] ?? ''),
            'head_scripts' => $all['head_scripts'] ?? '',
            'body_scripts' => $all['body_scripts'] ?? '',
            'robots_txt' => $all['robots_txt'] ?? '',
            'app_ads_txt' => $appAds,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Ayarlar')
                    ->tabs([
                        Tab::make('Genel & Marka')
                            ->icon('heroicon-o-home')
                            ->schema([
                                Section::make('Ana Sayfa ve Marka Bilgileri')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('Site Adı')
                                            ->required(),
                                        TextInput::make('copyright_text')
                                            ->label('Telif Hakkı Metni'),
                                        TextInput::make('hero_title')
                                            ->label('Ana Sayfa Hero Başlığı')
                                            ->columnSpanFull(),
                                        Textarea::make('hero_lead')
                                            ->label('Ana Sayfa Hero Açıklaması')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Textarea::make('footer_text')
                                            ->label('Footer Kısa Açıklama')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('İletişim & Sosyal Medya')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('İletişim Bilgileri')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->label('Kurumsal E-posta')
                                            ->email()
                                            ->required(),
                                        TextInput::make('contact_phone')
                                            ->label('Telefon (Opsiyonel)')
                                            ->placeholder('Boş bırakılırsa sitede gösterilmez'),
                                        TextInput::make('contact_address')
                                            ->label('Konum / Adres'),
                                        TextInput::make('working_hours')
                                            ->label('Çalışma Saatleri'),
                                        TextInput::make('notification_email')
                                            ->label('Form Bildirim E-postası')
                                            ->email()
                                            ->helperText('Yeni iletişim veya teklif formu geldiğinde bildirim gönderilecek adres.'),
                                        Toggle::make('send_email_notifications')
                                            ->label('E-posta Bildirimi Gönder')
                                            ->inline(false),
                                    ]),

                                Section::make('Sosyal Medya Hesapları')
                                    ->description('Yalnızca aktif olan ve URL girilmiş hesaplar sitede görünür.')
                                    ->schema([
                                        Repeater::make('social_links')
                                            ->label('Hesaplar')
                                            ->schema([
                                                Select::make('platform')
                                                    ->label('Platform')
                                                    ->options([
                                                        'instagram' => 'Instagram',
                                                        'x' => 'X (Twitter)',
                                                        'linkedin' => 'LinkedIn',
                                                        'github' => 'GitHub',
                                                        'youtube' => 'YouTube',
                                                        'tiktok' => 'TikTok',
                                                        'website' => 'Web Sitesi',
                                                    ])
                                                    ->required(),
                                                TextInput::make('label')
                                                    ->label('Görünen Ad')
                                                    ->required(),
                                                TextInput::make('url')
                                                    ->label('Profil URL')
                                                    ->url()
                                                    ->columnSpan(2),
                                                Toggle::make('is_active')
                                                    ->label('Aktif')
                                                    ->default(true)
                                                    ->inline(false),
                                            ])
                                            ->columns(5)
                                            ->addActionLabel('Sosyal Medya Hesabı Ekle'),
                                    ]),
                            ]),

                        Tab::make('Kampanya Bandı')
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Section::make('Klinik ve Petshop Paketleri Üst Duyuru Bandı')
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('promo_enabled')
                                            ->label('Duyuru Bandını Göster')
                                            ->columnSpanFull(),
                                        TextInput::make('promo_badge')
                                            ->label('Rozet Metni')
                                            ->placeholder('%25 İndirim'),
                                        TextInput::make('promo_text')
                                            ->label('Ana Duyuru Metni')
                                            ->placeholder('Lansmana Özel %25 İndirim'),
                                        TextInput::make('promo_quota')
                                            ->label('Alt Not / Kontenjan')
                                            ->placeholder('(Sınırlı Kontenjan)'),
                                        TextInput::make('promo_cta_text')
                                            ->label('Buton Metni')
                                            ->placeholder('Teklif alın →'),
                                    ]),
                            ]),

                        Tab::make('SEO, Analitik & JSON-LD')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Section::make('Meta ve Arama Motoru Ayarları')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('meta_title_suffix')
                                            ->label('Sayfa Başlığı Eki (Title Suffix)')
                                            ->placeholder('Alaz Development'),
                                        TextInput::make('google_site_verification')
                                            ->label('Google Search Console Doğrulama Kodu')
                                            ->placeholder('google-site-verification content değeri'),
                                        Textarea::make('default_meta_description')
                                            ->label('Varsayılan Meta Açıklama')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Google Analytics, GTM & Meta Pixel')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('google_analytics_id')
                                            ->label('Google Analytics 4 (GA4) ID')
                                            ->placeholder('G-XXXXXXXXXX'),
                                        TextInput::make('gtm_id')
                                            ->label('Google Tag Manager ID')
                                            ->placeholder('GTM-XXXXXXXX'),
                                        TextInput::make('meta_pixel_id')
                                            ->label('Meta (Facebook) Pixel ID')
                                            ->placeholder('1851953602711787'),
                                    ]),

                                Section::make('JSON-LD, Özel Scriptler, robots.txt & app-ads.txt')
                                    ->schema([
                                        Textarea::make('organization_json_ld')
                                            ->label('Kuruluş JSON-LD (Schema.org Organization)')
                                            ->rows(6)
                                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;']),
                                        Textarea::make('head_scripts')
                                            ->label('Özel <head> Kodları (Opsiyonel)')
                                            ->rows(3)
                                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;']),
                                        Textarea::make('body_scripts')
                                            ->label('Özel <body> Sonu Kodları (Opsiyonel)')
                                            ->rows(3)
                                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;']),
                                        Textarea::make('robots_txt')
                                            ->label('robots.txt İçeriği')
                                            ->rows(5)
                                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;']),
                                        Textarea::make('app_ads_txt')
                                            ->label('app-ads.txt İçeriği (Google AdMob / Mağaza Doğrulama)')
                                            ->rows(3)
                                            ->helperText('Kaydedildiğinde doğrudan public/app-ads.txt dosyasına da yazılır.')
                                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;']),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        SiteSetting::setMany($state, 'general');

        if (isset($state['app_ads_txt']) && is_string($state['app_ads_txt'])) {
            $cleanAppAds = trim($state['app_ads_txt']);
            @File::put(public_path('app-ads.txt'), $cleanAppAds);
            @File::put(base_path('app-ads.txt'), $cleanAppAds);
        }

        Notification::make()
            ->title('Ayarlar Kaydedildi')
            ->body('Site, iletişim, SEO ve app-ads.txt ayarlarınız güncellendi.')
            ->success()
            ->send();
    }
}
