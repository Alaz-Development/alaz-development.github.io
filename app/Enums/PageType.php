<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PageType: string implements HasColor, HasLabel
{
    case Legal = 'legal';
    case AppLegal = 'app_legal';
    case Custom = 'custom';

    public function getLabel(): string
    {
        return match ($this) {
            self::Legal => 'Genel Yasal Sözleşme',
            self::AppLegal => 'Uygulama Sözleşmesi',
            self::Custom => 'Özel Sayfa',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Legal => 'warning',
            self::AppLegal => 'info',
            self::Custom => 'success',
        };
    }
}
