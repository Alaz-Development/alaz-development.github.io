<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AppStage: string implements HasColor, HasLabel
{
    case Research = 'research';
    case Design = 'design';
    case Development = 'development';
    case ClosedTest = 'closed_test';
    case OpenTest = 'open_test';
    case Live = 'live';
    case Maintenance = 'maintenance';

    public function getLabel(): string
    {
        return match ($this) {
            self::Research => 'Araştırma',
            self::Design => 'Tasarım',
            self::Development => 'Geliştirme',
            self::ClosedTest => 'Kapalı Test',
            self::OpenTest => 'Açık Test',
            self::Live => 'Yayında',
            self::Maintenance => 'Bakımda',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Research => 'gray',
            self::Design => 'info',
            self::Development => 'warning',
            self::ClosedTest => 'primary',
            self::OpenTest => 'info',
            self::Live => 'success',
            self::Maintenance => 'danger',
        };
    }

    public function defaultProgress(): int
    {
        return match ($this) {
            self::Research => 15,
            self::Design => 35,
            self::Development => 60,
            self::ClosedTest => 80,
            self::OpenTest => 90,
            self::Live => 100,
            self::Maintenance => 100,
        };
    }

    public function badgeCssClass(): string
    {
        return match ($this) {
            self::Research => 'stage-research',
            self::Design => 'stage-design',
            self::Development => 'stage-development',
            self::ClosedTest => 'stage-closed-test',
            self::OpenTest => 'stage-open-test',
            self::Live => 'stage-live',
            self::Maintenance => 'stage-maintenance',
        };
    }
}
