<?php

namespace App\Filament\Resources;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactMessageType;
use App\Enums\ReferralUsageStatus;
use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static string|UnitEnum|null $navigationGroup = 'İletişim & Talepler';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Mesaj / Teklif Talebi';

    protected static ?string $pluralModelLabel = 'Gelen Mesajlar & Teklifler';

    protected static ?string $navigationLabel = 'Gelen Mesajlar';

    public static function getNavigationBadge(): ?string
    {
        $count = ContactMessage::query()->where('status', ContactMessageStatus::New->value)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gönderen Bilgileri')
                    ->columns(2)
                    ->schema([
                        Select::make('type')
                            ->label('Talep Türü')
                            ->options(ContactMessageType::class)
                            ->disabled(),
                        Select::make('status')
                            ->label('Durum')
                            ->options(ContactMessageStatus::class)
                            ->required(),
                        TextInput::make('name')
                            ->label('Ad Soyad')
                            ->disabled(),
                        TextInput::make('email')
                            ->label('E-posta')
                            ->disabled(),
                        TextInput::make('phone')
                            ->label('Telefon')
                            ->disabled(),
                        TextInput::make('company_name')
                            ->label('İşletme / Klinik Adı')
                            ->disabled(),
                    ]),

                Section::make('Paket & Teklif Detayları')
                    ->columns(2)
                    ->visible(fn (?ContactMessage $record): bool => $record !== null && $record->type !== ContactMessageType::Contact)
                    ->schema([
                        TextInput::make('package_name')
                            ->label('Seçilen Paket')
                            ->disabled(),
                        TextInput::make('profession')
                            ->label('Uzmanlık / Sektör')
                            ->disabled(),
                        TextInput::make('team_size')
                            ->label('Uzman / Ekip Sayısı')
                            ->disabled(),
                        TextInput::make('preferred_contact')
                            ->label('Tercih Edilen İletişim')
                            ->disabled(),
                        TextInput::make('timeline')
                            ->label('Hedeflenen Başlangıç')
                            ->disabled(),
                        TextInput::make('referral_code')
                            ->label('Referans Kodu')
                            ->disabled(),
                        Toggle::make('has_existing_site')
                            ->label('Mevcut Web Sitesi Var mı?')
                            ->disabled(),
                        TextInput::make('existing_site_url')
                            ->label('Mevcut Web Sitesi')
                            ->disabled(),
                    ]),

                Section::make('Referans & Komisyon Takibi')
                    ->columns(2)
                    ->visible(fn (?ContactMessage $record): bool => $record !== null && (filled($record->referral_code) || $record->referral_code_id !== null))
                    ->schema([
                        TextInput::make('discount_snapshot')
                            ->label('Uygulanan İndirim')
                            ->disabled(),
                        Select::make('referral_status')
                            ->label('Referans Durumu')
                            ->options(ReferralUsageStatus::class)
                            ->default(ReferralUsageStatus::Pending),
                        TextInput::make('sale_amount')
                            ->label('Satış Tutarı (TL)')
                            ->numeric()
                            ->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, ?ContactMessage $record): void {
                                if ($record?->referralCode !== null && is_numeric($state)) {
                                    $set('commission_amount', $record->referralCode->calculateCommission((float) $state));
                                }
                            }),
                        TextInput::make('commission_amount')
                            ->label('Hak Edilen Komisyon (TL)')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Satış tutarı girildiğinde referans kodunun oranına göre otomatik hesaplanır; isterseniz elle düzenleyebilirsiniz.'),
                    ]),

                Section::make('Mesaj & Yönetici Notları')
                    ->schema([
                        TextInput::make('subject')
                            ->label('Konu')
                            ->disabled()
                            ->visible(fn (?ContactMessage $record): bool => filled($record?->subject)),
                        Textarea::make('message')
                            ->label('Mesaj')
                            ->rows(5)
                            ->disabled(),
                        Textarea::make('admin_notes')
                            ->label('Yönetici Notları (İç Kullanım)')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tür')
                    ->badge()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Ad Soyad')
                    ->searchable()
                    ->description(fn (ContactMessage $record): string => $record->company_name ?: $record->email),
                TextColumn::make('package_name')
                    ->label('Paket / Konu')
                    ->state(fn (ContactMessage $record): string => $record->package_name ?: ($record->subject ?: 'Genel Mesaj'))
                    ->searchable(),
                TextColumn::make('referral_code')
                    ->label('Referans')
                    ->badge()
                    ->color('success')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('referral_status')
                    ->label('Ref. Durumu')
                    ->badge()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Talep Türü')
                    ->options(ContactMessageType::class),
                SelectFilter::make('status')
                    ->label('Durum')
                    ->options(ContactMessageStatus::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()->label('İncele'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}
