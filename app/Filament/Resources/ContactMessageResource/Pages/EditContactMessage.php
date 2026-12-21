<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Enums\ContactMessageStatus;
use App\Filament\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditContactMessage extends EditRecord
{
    protected static string $resource = ContactMessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var ContactMessage $model */
        $model = $this->getRecord();
        if ($model->status === ContactMessageStatus::New) {
            $model->forceFill([
                'status' => ContactMessageStatus::Read,
                'read_at' => now(),
            ])->saveQuietly();
            $this->fillForm();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
