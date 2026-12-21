<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum FaqGroup: string implements HasColor, HasLabel
{
    case General = 'general';
    case Klinik = 'klinik';
    case Petshop = 'petshop';

    public function getLabel(): string
    {
        return match ($this) {
            self::General => 'Genel',
            self::Klinik => 'Klinik Paketleri',
            self::Petshop => 'Petshop Paketleri',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::General => 'gray',
            self::Klinik => 'primary',
            self::Petshop => 'warning',
        };
    }
}
