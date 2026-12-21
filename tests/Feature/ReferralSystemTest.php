<?php

namespace Tests\Feature;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactMessageType;
use App\Enums\ReferralRewardType;
use App\Enums\ReferralScope;
use App\Enums\ReferralUsageStatus;
use App\Http\Middleware\CaptureReferralCode;
use App\Models\ContactMessage;
use App\Models\ReferralCode;
use Database\Seeders\AlazContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AlazContentSeeder::class);
    }

    public function test_referral_validate_api_handles_valid_and_invalid_states(): void
    {
        ReferralCode::query()->create([
            'code' => 'ALAZ-KLINIK',
            'owner_name' => 'Uzm. Dyt. Selin Demir',
            'scope' => ReferralScope::Klinik,
            'discount_type' => ReferralRewardType::Percent,
            'discount_value' => 15,
            'commission_type' => ReferralRewardType::Percent,
            'commission_value' => 10,
            'is_active' => true,
        ]);

        ReferralCode::query()->create([
            'code' => 'ALAZ-EXPIRED',
            'owner_name' => 'Eski Partner',
            'scope' => ReferralScope::All,
            'discount_type' => ReferralRewardType::Percent,
            'discount_value' => 10,
            'commission_type' => ReferralRewardType::Percent,
            'commission_value' => 10,
            'expires_at' => now()->subDay(),
            'is_active' => true,
        ]);

        $this->getJson('/api/v1/referrals/validate?code=alaz-klinik&scope=klinik')
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'code' => 'ALAZ-KLINIK',
                'scope' => 'klinik',
                'discount' => [
                    'type' => 'percent',
                    'value' => 15,
                    'label' => '%15',
                ],
            ]);

        $this->getJson('/api/v1/referrals/validate?code=ALAZ-KLINIK&scope=petshop')
            ->assertOk()
            ->assertJson([
                'valid' => false,
                'reason' => 'scope_mismatch',
            ]);

        $this->getJson('/api/v1/referrals/validate?code=ALAZ-EXPIRED&scope=klinik')
            ->assertOk()
            ->assertJson([
                'valid' => false,
                'reason' => 'expired',
            ]);

        $this->getJson('/api/v1/referrals/validate?code=OLMAYAN-KOD')
            ->assertOk()
            ->assertJson([
                'valid' => false,
                'reason' => 'not_found',
            ]);
    }

    public function test_partner_panel_me_api_returns_masked_usages_stats_and_whatsapp_share(): void
    {
        $referral = ReferralCode::query()->create([
            'code' => 'ALAZ-PATI',
            'owner_name' => 'Pati Veteriner Kliniği',
            'owner_company' => 'Pati Vet',
            'scope' => ReferralScope::Petshop,
            'discount_type' => ReferralRewardType::Fixed,
            'discount_value' => 1500,
            'commission_type' => ReferralRewardType::Percent,
            'commission_value' => 10,
            'clicks_count' => 12,
            'uses_count' => 2,
            'is_active' => true,
        ]);

        ContactMessage::query()->create([
            'type' => ContactMessageType::PetshopQuote,
            'status' => ContactMessageStatus::New,
            'name' => 'Ayşe Yılmaz',
            'email' => 'ayse@ornek.com',
            'package_name' => 'Petshop - Büyüme Paketi',
            'referral_code' => $referral->code,
            'referral_code_id' => $referral->id,
            'referral_status' => ReferralUsageStatus::Converted,
            'sale_amount' => 20000,
            'commission_amount' => 2000,
            'message' => 'Demo talep ediyorum.',
            'kvkk_accepted' => true,
        ]);

        ContactMessage::query()->create([
            'type' => ContactMessageType::PetshopQuote,
            'status' => ContactMessageStatus::Replied,
            'name' => 'Mehmet Kaya',
            'email' => 'mehmet@ornek.com',
            'package_name' => 'Petshop - Kurumsal Paket',
            'referral_code' => $referral->code,
            'referral_code_id' => $referral->id,
            'referral_status' => ReferralUsageStatus::Paid,
            'sale_amount' => 30000,
            'commission_amount' => 3000,
            'message' => 'Kurumsal paket bilgisi.',
            'kvkk_accepted' => true,
        ]);

        $this->getJson('/api/v1/referrals/me')->assertUnauthorized();
        $this->withHeader('Authorization', 'Bearer invalid-token')
            ->getJson('/api/v1/referrals/me')
            ->assertUnauthorized();

        $response = $this->withHeader('Authorization', 'Bearer '.$referral->api_token)
            ->getJson('/api/v1/referrals/me')
            ->assertOk()
            ->assertJsonPath('referral.code', 'ALAZ-PATI')
            ->assertJsonPath('referral.discount.label', '1.500 TL')
            ->assertJsonPath('referral.commission.label', '%10')
            ->assertJsonPath('stats.clicks_count', 12)
            ->assertJsonPath('stats.total_uses', 2)
            ->assertJsonPath('stats.converted_count', 1)
            ->assertJsonPath('stats.paid_count', 1)
            ->assertJsonPath('stats.total_earned_commission', 5000)
            ->assertJsonPath('stats.paid_commission', 3000)
            ->assertJsonPath('stats.pending_commission', 2000);

        $json = $response->json();
        $this->assertStringContainsString('ALAZ-PATI', $json['share']['whatsapp_text']);
        $this->assertStringStartsWith('https://wa.me/?text=', $json['share']['whatsapp_url']);
        $this->assertStringContainsString('/petshop-paketleri?ref=ALAZ-PATI', $json['share']['petshop_url']);

        // KVKK maskeleme kontrolü: gerçek isim veya e-posta sızmamalı
        $rawBody = $response->getContent();
        $this->assertStringNotContainsString('Ayşe Yılmaz', $rawBody);
        $this->assertStringNotContainsString('ayse@ornek.com', $rawBody);
        $this->assertContains('A*** Y***', array_column($json['usages'], 'masked_name'));
        $this->assertContains('M*** K***', array_column($json['usages'], 'masked_name'));
    }

    public function test_ref_query_sets_cookie_and_increments_clicks_once_per_session(): void
    {
        $referral = ReferralCode::query()->create([
            'code' => 'ALAZ-TRACK',
            'owner_name' => 'Partner Test',
            'scope' => ReferralScope::All,
            'discount_type' => ReferralRewardType::Percent,
            'discount_value' => 10,
            'commission_type' => ReferralRewardType::Percent,
            'commission_value' => 10,
            'is_active' => true,
        ]);

        $this->get('/?ref=alaz-track')
            ->assertOk()
            ->assertCookie(CaptureReferralCode::COOKIE_NAME, 'ALAZ-TRACK');

        $this->assertSame(1, $referral->fresh()->clicks_count);

        // Aynı oturumda ikinci ziyarette tıklama artmamalı
        $this->get('/klinik-paketleri?ref=alaz-track')->assertOk();
        $this->assertSame(1, $referral->fresh()->clicks_count);
    }

    public function test_quote_form_rejects_invalid_referral_code_and_tracks_valid_usage(): void
    {
        $referral = ReferralCode::query()->create([
            'code' => 'ALAZ-GECERLI',
            'owner_name' => 'Dr. Ali Veli',
            'scope' => ReferralScope::Klinik,
            'discount_type' => ReferralRewardType::Percent,
            'discount_value' => 12,
            'commission_type' => ReferralRewardType::Percent,
            'commission_value' => 10,
            'is_active' => true,
        ]);

        // Geçersiz kod reddedilmeli
        $this->from('/klinik-paketleri')->post('/iletisim-gonder', [
            'type' => 'klinik_quote',
            'name' => 'Test Kullanıcı',
            'email' => 'test@ornek.com',
            'referral_code' => 'SAHTE-KOD',
            'message' => 'Teklif almak istiyorum.',
            'kvkk_accepted' => '1',
        ])->assertSessionHasErrors('referral_code');

        // Geçerli kod kabul edilmeli ve kullanım sayacı artmalı
        $this->from('/klinik-paketleri')->post('/iletisim-gonder', [
            'type' => 'klinik_quote',
            'name' => 'Test Kullanıcı',
            'email' => 'test@ornek.com',
            'package_name' => 'Klinik - Profesyonel Paket',
            'referral_code' => 'alaz-gecerli',
            'message' => 'Teklif almak istiyorum.',
            'kvkk_accepted' => '1',
        ])->assertRedirect('/klinik-paketleri#teklif-formu');

        $this->assertSame(1, $referral->fresh()->uses_count);
        $this->assertDatabaseHas('contact_messages', [
            'referral_code' => 'ALAZ-GECERLI',
            'referral_code_id' => $referral->id,
            'referral_status' => ReferralUsageStatus::Pending->value,
            'discount_snapshot' => '%12',
        ]);
    }
}
