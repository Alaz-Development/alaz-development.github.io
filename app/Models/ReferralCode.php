<?php

namespace App\Models;

use App\Enums\ReferralRewardType;
use App\Enums\ReferralScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ReferralCode extends Model
{
    protected $fillable = [
        'code',
        'api_token',
        'owner_name',
        'owner_company',
        'owner_email',
        'owner_phone',
        'scope',
        'discount_type',
        'discount_value',
        'commission_type',
        'commission_value',
        'max_uses',
        'uses_count',
        'clicks_count',
        'expires_at',
        'is_active',
        'whatsapp_template',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scope' => ReferralScope::class,
            'discount_type' => ReferralRewardType::class,
            'discount_value' => 'decimal:2',
            'commission_type' => ReferralRewardType::class,
            'commission_value' => 'decimal:2',
            'max_uses' => 'integer',
            'uses_count' => 'integer',
            'clicks_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ReferralCode $referral): void {
            if (blank($referral->code)) {
                $referral->code = self::generateUniqueCode();
            } else {
                $referral->code = self::normalizeCode($referral->code);
            }

            if (blank($referral->api_token)) {
                $referral->api_token = self::generateApiToken();
            }
        });
    }

    public static function normalizeCode(string $raw): string
    {
        $upper = mb_strtoupper(trim($raw), 'UTF-8');
        $clean = preg_replace('/[^A-Z0-9\-_]/', '', $upper) ?? '';

        return mb_substr($clean, 0, 64);
    }

    public static function generateUniqueCode(string $prefix = 'ALAZ'): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        for ($attempt = 0; $attempt < 30; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            $candidate = strtoupper(trim($prefix)).'-'.$suffix;
            if (! self::query()->where('code', $candidate)->exists()) {
                return $candidate;
            }
        }

        return strtoupper(trim($prefix)).'-'.strtoupper(Str::random(8));
    }

    public static function generateApiToken(): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $token = 'ref_'.bin2hex(random_bytes(28));
            if (! self::query()->where('api_token', $token)->exists()) {
                return $token;
            }
        }

        return 'ref_'.Str::random(56);
    }

    public static function findByCode(string $rawCode): ?self
    {
        $normalized = self::normalizeCode($rawCode);
        if ($normalized === '') {
            return null;
        }

        return self::query()->where('code', $normalized)->first();
    }

    public function usages(): HasMany
    {
        return $this->hasMany(ContactMessage::class, 'referral_code_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return array{valid: bool, reason: ?string, message: string}
     */
    public function validateForScope(?string $requestedScope = null): array
    {
        if (! $this->is_active) {
            return [
                'valid' => false,
                'reason' => 'inactive',
                'message' => 'Bu referans kodu şu anda aktif değil.',
            ];
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return [
                'valid' => false,
                'reason' => 'expired',
                'message' => 'Bu referans kodunun geçerlilik süresi dolmuş.',
            ];
        }

        if ($this->max_uses !== null && $this->uses_count >= $this->max_uses) {
            return [
                'valid' => false,
                'reason' => 'limit_reached',
                'message' => 'Bu referans kodu maksimum kullanım limitine ulaşmış.',
            ];
        }

        $scope = $this->scope ?? ReferralScope::All;
        if (! $scope->matches($requestedScope)) {
            return [
                'valid' => false,
                'reason' => 'scope_mismatch',
                'message' => "Bu referans kodu yalnızca {$scope->getLabel()} için geçerlidir.",
            ];
        }

        $discountText = $this->discountLabel();
        $message = $discountText !== 'Yok'
            ? "Geçerli referans kodu: {$discountText} ek indirim avantajı uygulanır."
            : 'Geçerli referans kodu doğrulandı.';

        return [
            'valid' => true,
            'reason' => null,
            'message' => $message,
        ];
    }

    public function discountLabel(): string
    {
        $type = $this->discount_type ?? ReferralRewardType::Percent;

        return $type->formatValue($this->discount_value);
    }

    public function commissionLabel(): string
    {
        $type = $this->commission_type ?? ReferralRewardType::Percent;

        return $type->formatValue($this->commission_value);
    }

    public function calculateCommission(float $saleAmount): float
    {
        $value = (float) ($this->commission_value ?? 0);
        if ($value <= 0) {
            return 0.0;
        }

        $type = $this->commission_type ?? ReferralRewardType::Percent;

        return match ($type) {
            ReferralRewardType::Percent => round($saleAmount * ($value / 100), 2),
            ReferralRewardType::Fixed => round($value, 2),
        };
    }

    /**
     * @return array{klinik_url: string, petshop_url: string, default_url: string}
     */
    public function shareUrls(): array
    {
        $base = rtrim((string) config('app.url', url('/')), '/');
        $query = '?ref='.rawurlencode($this->code);

        $klinikUrl = "{$base}/klinik-paketleri{$query}";
        $petshopUrl = "{$base}/petshop-paketleri{$query}";

        $defaultUrl = match ($this->scope ?? ReferralScope::All) {
            ReferralScope::Klinik => $klinikUrl,
            ReferralScope::Petshop => $petshopUrl,
            ReferralScope::All => $klinikUrl,
        };

        return [
            'klinik_url' => $klinikUrl,
            'petshop_url' => $petshopUrl,
            'default_url' => $defaultUrl,
        ];
    }

    public function whatsappMessage(): string
    {
        $urls = $this->shareUrls();
        $discount = $this->discountLabel();

        if (filled($this->whatsapp_template)) {
            return str_replace(
                ['{code}', '{discount}', '{link}', '{klinik_link}', '{petshop_link}'],
                [$this->code, $discount, $urls['default_url'], $urls['klinik_url'], $urls['petshop_url']],
                (string) $this->whatsapp_template,
            );
        }

        $discountPart = $discount !== 'Yok'
            ? "{$discount} ek indirim kazanabilirsiniz"
            : 'özel avantajlardan yararlanabilirsiniz';

        return "Merhaba! Alaz Development web ve yönetim paneli paketlerinde {$this->code} referans kodumla {$discountPart}. İncelemek için: {$urls['default_url']}";
    }

    public function whatsappShareUrl(): string
    {
        return 'https://wa.me/?text='.rawurlencode($this->whatsappMessage());
    }
}
