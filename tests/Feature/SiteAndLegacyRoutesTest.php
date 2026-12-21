<?php

namespace Tests\Feature;

use App\Enums\AppStage;
use App\Enums\ContactMessageType;
use App\Enums\PageType;
use App\Models\AppItem;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Services\SelfUpdateService;
use Database\Seeders\AlazContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiteAndLegacyRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AlazContentSeeder::class);
    }

    public function test_all_legacy_urls_return_200_and_never_404(): void
    {
        $legacyRoutes = [
            '/',
            '/uygulamalar',
            '/klinik-paketleri',
            '/petshop-paketleri',
            '/gizlilik-sozlesmesi',
            '/kullanim-kosullari',
            '/kvkk',
            '/dini-ajandam-gizlilik',
            '/dini-ajandam-kosullar',
            '/ebced-hesaplayici-gizlilik',
            '/ebced-hesaplayici-kosullar',
            '/lahmacun-ustasi-gizlilik',
            '/lahmacun-ustasi-kosullar',
            '/vinil-ustasi-gizlilik',
            '/vinil-ustasi-kosullar',
            '/blog',
            '/sitemap.xml',
            '/robots.txt',
        ];

        foreach ($legacyRoutes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed asserting 200 for {$uri}");
        }
    }

    public function test_app_ads_txt_is_preserved(): void
    {
        $this->assertFileExists(public_path('app-ads.txt'));
        $this->assertStringContainsString('pub-2171908341466488', file_get_contents(public_path('app-ads.txt')));

        $this->get('/app-ads.txt')
            ->assertOk()
            ->assertSee('pub-2171908341466488');
    }

    public function test_legacy_html_urls_301_redirect_to_extensionless_urls(): void
    {
        $this->get('/index.html')->assertRedirect('/')->assertStatus(301);
        $this->get('/dini-ajandam-gizlilik.html')->assertRedirect('/dini-ajandam-gizlilik')->assertStatus(301);
        $this->get('/klinik-paketleri.html?uzman=diyetisyen')
            ->assertRedirect('/klinik-paketleri?uzman=diyetisyen')
            ->assertStatus(301);
    }

    public function test_whatsapp_number_is_completely_removed_from_public_pages(): void
    {
        foreach (['/', '/uygulamalar', '/klinik-paketleri', '/petshop-paketleri'] as $uri) {
            $content = $this->get($uri)->assertOk()->getContent();
            $this->assertStringNotContainsString('wa.me', $content, "Found wa.me on {$uri}");
            $this->assertStringNotContainsString('905453551531', $content, "Found old WhatsApp number on {$uri}");
        }
    }

    public function test_app_progress_bar_stage_and_active_passive_links_render_correctly(): void
    {
        AppItem::query()->create([
            'name' => 'Yeni Test Uygulaması',
            'slug' => 'yeni-test-uygulamasi',
            'tagline' => 'Kapalı test aşamasındaki uygulama.',
            'stage' => AppStage::ClosedTest,
            'progress' => 75,
            'version' => '0.9.1',
            'links' => [
                ['label' => 'Aktif Beta Linki', 'type' => 'test', 'url' => 'https://example.com/beta', 'is_active' => true],
                ['label' => 'Pasif Mağaza Linki', 'type' => 'app_store', 'url' => 'https://example.com/ios', 'is_active' => false],
            ],
            'is_active' => true,
            'sort_order' => 10,
        ]);

        $this->get('/uygulamalar')
            ->assertOk()
            ->assertSee('Yeni Test Uygulaması')
            ->assertSee('Kapalı Test')
            ->assertSee('%75')
            ->assertSee('Aktif Beta Linki')
            ->assertDontSee('Pasif Mağaza Linki');
    }

    public function test_contact_and_package_quote_forms_save_to_database(): void
    {
        \App\Models\ReferralCode::query()->create([
            'code' => 'ALAZ-REF1',
            'owner_name' => 'Dr. Mehmet Kaya',
            'scope' => \App\Enums\ReferralScope::Klinik,
            'discount_type' => \App\Enums\ReferralRewardType::Percent,
            'discount_value' => 10,
            'commission_type' => \App\Enums\ReferralRewardType::Percent,
            'commission_value' => 10,
            'is_active' => true,
        ]);

        $this->from('/klinik-paketleri')->post('/iletisim-gonder', [
            'type' => 'klinik_quote',
            'name' => 'Uzm. Psk. Ayşe Yılmaz',
            'email' => 'ayse@ornek.com',
            'phone' => '05551112233',
            'company_name' => 'Huzur Psikoloji',
            'package_name' => 'Klinik - Profesyonel Paket',
            'profession' => 'Psikolog / Klinik Psikolog',
            'team_size' => '2 uzman',
            'preferred_contact' => 'E-posta',
            'timeline' => 'Hemen başlamak istiyorum',
            'referral_code' => 'alaz-ref1',
            'message' => 'Profesyonel paket için demo ve teklif rica ediyorum.',
            'kvkk_accepted' => '1',
        ])->assertRedirect('/klinik-paketleri#teklif-formu');

        $this->assertDatabaseHas('contact_messages', [
            'type' => ContactMessageType::KlinikQuote->value,
            'name' => 'Uzm. Psk. Ayşe Yılmaz',
            'package_name' => 'Klinik - Profesyonel Paket',
            'referral_code' => 'ALAZ-REF1',
        ]);
    }

    public function test_custom_pages_and_blog_posts_work(): void
    {
        Page::query()->create([
            'title' => 'Hakkımızda Detay',
            'slug' => 'hakkimizda-detay',
            'type' => PageType::Custom,
            'content' => '<p>Özel sayfa içeriği.</p>',
            'is_published' => true,
        ]);

        $this->get('/hakkimizda-detay')
            ->assertOk()
            ->assertSee('Hakkımızda Detay')
            ->assertSee('Özel sayfa içeriği.');

        $cat = PostCategory::query()->first();
        Post::query()->create([
            'post_category_id' => $cat?->id,
            'title' => 'Yeni Sürüm Yayında',
            'slug' => 'yeni-surum-yayinda',
            'excerpt' => 'Kısa özet.',
            'content' => '<p>Resimli blog yazısı içeriği.</p>',
            'is_published' => true,
            'published_at' => now()->subMinute(),
        ]);

        $this->get('/blog')->assertOk()->assertSee('Yeni Sürüm Yayında');
        $this->get('/blog/yeni-surum-yayinda')->assertOk()->assertSee('Resimli blog yazısı içeriği.');
    }

    public function test_admin_panel_pages_load_for_authenticated_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/app-items')->assertOk();
        $this->actingAs($user)->get('/admin/pages')->assertOk();
        $this->actingAs($user)->get('/admin/posts')->assertOk();
        $this->actingAs($user)->get('/admin/contact-messages')->assertOk();
        $this->actingAs($user)->get('/admin/referral-codes')->assertOk();
        $this->actingAs($user)->get('/admin/faqs')->assertOk();
        $this->actingAs($user)->get('/admin/site-settings')->assertOk();
    }

    public function test_self_updater_detects_new_github_release(): void
    {
        Http::fake([
            'api.github.com/repos/*/releases/latest' => Http::response([
                'tag_name' => 'v1.2.0',
                'name' => 'Release v1.2.0',
                'body' => 'Yeni özellikler eklendi.',
                'published_at' => '2026-12-22T10:00:00Z',
                'html_url' => 'https://github.com/Alaz-Development/alazdev.github.io/releases/tag/v1.2.0',
                'zipball_url' => 'https://api.github.com/repos/Alaz-Development/alazdev.github.io/zipball/v1.2.0',
                'assets' => [
                    [
                        'name' => 'alaz-web-v1.2.0-update.zip',
                        'url' => 'https://api.github.com/repos/Alaz-Development/alazdev.github.io/releases/assets/1',
                        'size' => 10485760,
                    ],
                    [
                        'name' => 'alaz-web-v1.2.0-update.zip.sha256',
                        'url' => 'https://api.github.com/repos/Alaz-Development/alazdev.github.io/releases/assets/2',
                    ],
                ],
            ], 200),
        ]);

        $info = app(SelfUpdateService::class)->checkForUpdate(forceRefresh: true);

        $this->assertTrue($info['has_update']);
        $this->assertSame('1.2.0', $info['latest_version']);
        $this->assertTrue($info['includes_vendor']);
        $this->assertNotNull($info['checksum_url']);
    }

    public function test_installer_runs_without_default_admin_and_creates_custom_admin(): void
    {
        config(['updater.enforce_installer_in_tests' => true]);

        $this->get('/')->assertRedirect('/install');
        $this->get('/app-ads.txt')->assertOk();
        $this->get('/install')->assertOk()->assertSee('Sunucu Gereksinimleri');
        $this->get('/install/database')->assertOk();

        $this->withSession([
            'installer_db' => [
                'app_name' => 'Alaz Development',
                'app_url' => 'https://alazdevelopment.com',
                'db_connection' => 'sqlite',
                'db_database' => ':memory:',
            ],
        ])->get('/install/admin')
            ->assertOk()
            ->assertDontSee('AlazAdmin2026!')
            ->assertDontSee('admin@alazdevelopment.com');

        $this->withSession([
            'installer_db' => [
                'app_name' => 'Alaz Development',
                'app_url' => 'https://alazdevelopment.com',
                'db_connection' => 'sqlite',
                'db_database' => ':memory:',
            ],
        ])->post('/install/finish', [
            'admin_name' => 'Mert Alaz',
            'admin_email' => 'mert@alazdevelopment.com',
            'admin_password' => 'CokGucluSifre2026!',
            'admin_password_confirmation' => 'CokGucluSifre2026!',
        ])->assertRedirect('/install/complete');

        $this->assertDatabaseHas('users', [
            'name' => 'Mert Alaz',
            'email' => 'mert@alazdevelopment.com',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'admin@alazdevelopment.com',
        ]);

        // Cleanup lock file created by test
        @unlink(\App\Services\InstallerService::lockPath());
    }

    public function test_public_storage_fallback_serves_uploaded_files_and_blocks_traversal(): void
    {
        $testDir = storage_path('app/public/apps');
        if (! is_dir($testDir)) {
            mkdir($testDir, 0755, true);
        }

        $testFile = $testDir.DIRECTORY_SEPARATOR.'test-logo-fallback.png';
        // Minimal valid 1x1 PNG
        file_put_contents($testFile, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

        try {
            $this->assertStringEndsWith('/uploads/apps/test-logo-fallback.png', \Illuminate\Support\Facades\Storage::disk('public')->url('apps/test-logo-fallback.png'));

            $this->get('/uploads/apps/test-logo-fallback.png')
                ->assertOk()
                ->assertHeader('Content-Type', 'image/png');

            $this->get('/storage/apps/test-logo-fallback.png')
                ->assertOk()
                ->assertHeader('Content-Type', 'image/png');

            $this->get('/uploads/.gitignore')->assertNotFound();
            $this->get('/uploads/../.gitignore')->assertNotFound();
            $this->get('/uploads/apps/non-existent-file.png')->assertNotFound();
            $this->get('/storage/.gitignore')->assertNotFound();
            $this->get('/storage/../.gitignore')->assertNotFound();
        } finally {
            @unlink($testFile);
        }

        $htaccess = (string) file_get_contents(base_path('.htaccess'));
        $this->assertStringNotContainsString('|storage|', $htaccess);
        $this->assertStringContainsString('^storage/(app|framework|logs)/', $htaccess);
    }
}
