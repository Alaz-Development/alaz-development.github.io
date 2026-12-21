<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReferralScope: string implements HasColor, HasLabel
{
    case All = 'all';
    case Klinik = 'klinik';
    case Petshop = 'petshop';

    public function getLabel(): string
    {
        return match ($this) {
            self::All => 'Tüm Paketler',
            self::Klinik => 'Klinik Paketleri',
            self::Petshop => 'Petshop Paketleri',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::All => 'primary',
            self::Klinik => 'info',
            self::Petshop => 'warning',
        };
    }

    public function matches(?string $requestedScope): bool
    {
        if ($this === self::All || $requestedScope === null || $requestedScope === '' || $requestedScope === 'all') {
            return true;
        }

        $normalized = strtolower(trim($requestedScope));
        if ($normalized === 'klinik_quote') {
            $normalized = 'klinik';
        } elseif ($normalized === 'petshop_quote') {
            $normalized = 'petshop';
        }

        return $this->value === $normalized;
    }
}
