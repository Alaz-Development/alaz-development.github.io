<?php

namespace App\Filament\Resources\AppItemResource\Pages;

use App\Filament\Resources\AppItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAppItem extends EditRecord
{
    protected static string $resource = AppItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
