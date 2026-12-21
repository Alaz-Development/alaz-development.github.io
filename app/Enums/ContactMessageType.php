<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ContactMessageType: string implements HasColor, HasLabel
{
    case Contact = 'contact';
    case KlinikQuote = 'klinik_quote';
    case PetshopQuote = 'petshop_quote';

    public function getLabel(): string
    {
        return match ($this) {
            self::Contact => 'Genel İletişim',
            self::KlinikQuote => 'Klinik Teklif Talebi',
            self::PetshopQuote => 'Petshop Teklif Talebi',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Contact => 'gray',
            self::KlinikQuote => 'primary',
            self::PetshopQuote => 'warning',
        };
    }
}
