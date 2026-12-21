<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ReferralRewardType: string implements HasLabel
{
    case Percent = 'percent';
    case Fixed = 'fixed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Percent => 'Yüzde (%)',
            self::Fixed => 'Sabit Tutar (TL)',
        };
    }

    public function formatValue(float|int|string|null $value): string
    {
        $numeric = (float) ($value ?? 0);
        if ($numeric <= 0) {
            return 'Yok';
        }

        $formatted = fmod($numeric, 1.0) === 0.0
            ? number_format($numeric, 0, ',', '.')
            : number_format($numeric, 2, ',', '.');

        return match ($this) {
            self::Percent => "%{$formatted}",
            self::Fixed => "{$formatted} TL",
        };
    }
}
