<?php

namespace App\Filament\Resources\ReferralCodeResource\RelationManagers;

use App\Enums\ReferralUsageStatus;
use App\Models\ContactMessage;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsagesRelationManager extends RelationManager
{
    protected static string $relationship = 'usages';

    protected static ?string $title = 'Bu Kodu Kullanan Talepler';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Müşteri')
                    ->description(fn (ContactMessage $record): string => $record->company_name ?: $record->email),
                TextColumn::make('package_name')
                    ->label('Paket')
                    ->placeholder('—'),
                TextColumn::make('referral_status')
                    ->label('Referans Durumu')
                    ->badge()
                    ->default(ReferralUsageStatus::Pending),
                TextColumn::make('sale_amount')
                    ->label('Satış Tutarı')
                    ->money('TRY')
                    ->placeholder('—'),
                TextColumn::make('commission_amount')
                    ->label('Komisyon')
                    ->money('TRY')
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
