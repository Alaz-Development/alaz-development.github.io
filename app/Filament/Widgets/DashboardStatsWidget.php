<?php

namespace App\Filament\Widgets;

use App\Enums\ContactMessageStatus;
use App\Models\AppItem;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $unreadMessages = ContactMessage::query()
            ->where('status', ContactMessageStatus::New->value)
            ->count();

        $totalMessages = ContactMessage::query()->count();

        return [
            Stat::make('Aktif Uygulamalar', AppItem::query()->where('is_active', true)->count())
                ->description('Toplam '.AppItem::query()->count().' uygulama kayıtlı')
                ->icon('heroicon-o-device-phone-mobile')
                ->color('primary'),

            Stat::make('Okunmamış Mesaj / Teklif', $unreadMessages)
                ->description("Toplam {$totalMessages} gelen talep")
                ->icon('heroicon-o-inbox')
                ->color($unreadMessages > 0 ? 'danger' : 'success'),

            Stat::make('Blog Yazıları', Post::query()->where('is_published', true)->count())
                ->description('Yayında olan içerikler')
                ->icon('heroicon-o-newspaper')
                ->color('info'),

            Stat::make('Sayfalar & Sözleşmeler', Page::query()->where('is_published', true)->count())
                ->description('Yasal ve özel sayfalar')
                ->icon('heroicon-o-document-text')
                ->color('warning'),
        ];
    }
}
