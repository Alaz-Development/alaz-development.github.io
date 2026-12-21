<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReferralUsageStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Converted = 'converted';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Beklemede',
            self::Converted => 'Satışa Döndü',
            self::Paid => 'Komisyon Ödendi',
            self::Cancelled => 'İptal',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Converted => 'info',
            self::Paid => 'success',
            self::Cancelled => 'danger',
        };
    }
}
