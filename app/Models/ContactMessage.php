<?php

namespace App\Models;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactMessageType;
use App\Enums\ReferralUsageStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'type',
        'status',
        'name',
        'email',
        'phone',
        'company_name',
        'subject',
        'package_name',
        'profession',
        'team_size',
        'has_existing_site',
        'existing_site_url',
        'preferred_contact',
        'timeline',
        'referral_code',
        'referral_code_id',
        'referral_status',
        'sale_amount',
        'commission_amount',
        'discount_snapshot',
        'message',
        'kvkk_accepted',
        'source_url',
        'ip_address',
        'user_agent',
        'admin_notes',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ContactMessageType::class,
            'status' => ContactMessageStatus::class,
            'referral_status' => ReferralUsageStatus::class,
            'sale_amount' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'has_existing_site' => 'boolean',
            'kvkk_accepted' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function referralCode(): BelongsTo
    {
        return $this->belongsTo(ReferralCode::class, 'referral_code_id');
    }

    /**
     * KVKK uyumlu maskeli ad-soyad (örn. "Ayşe Yılmaz" -> "A*** Y***").
     */
    public function maskedName(): string
    {
        $parts = preg_split('/\s+/u', trim((string) $this->name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($parts === []) {
            return 'M***';
        }

        $masked = array_map(static function (string $part): string {
            $first = mb_substr($part, 0, 1, 'UTF-8');

            return mb_strtoupper($first, 'UTF-8').'***';
        }, $parts);

        return implode(' ', $masked);
    }
}
