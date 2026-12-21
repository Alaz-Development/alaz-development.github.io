<?php

namespace App\Filament\Resources\AppItemResource\Pages;

use App\Filament\Resources\AppItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAppItems extends ListRecords
{
    protected static string $resource = AppItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Yeni Uygulama Ekle'),
        ];
    }
}
