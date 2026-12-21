<?php

namespace App\Filament\Resources;

use App\Enums\ReferralRewardType;
use App\Enums\ReferralScope;
use App\Enums\ReferralUsageStatus;
use App\Filament\Resources\ReferralCodeResource\Pages;
use App\Filament\Resources\ReferralCodeResource\RelationManagers\UsagesRelationManager;
use App\Models\ReferralCode;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ReferralCodeResource extends Resource
{
    protected static ?string $model = ReferralCode::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-ticket';

    protected static string|UnitEnum|null $navigationGroup = 'İletişim & Talepler';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Referans Kodu';

    protected static ?string $pluralModelLabel = 'Referans Kodları';

    protected static ?string $navigationLabel = 'Referans Kodları';

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Referans Kodu & Sahip Bilgileri')
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Benzersiz Referans Kodu')
                            ->default(fn (): string => ReferralCode::generateUniqueCode())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(64)
                            ->extraInputAttributes(['style' => 'text-transform: uppercase; font-family: monospace; font-weight: 700;'])
                            ->suffixAction(
                                Action::make('generate_code')
                                    ->icon('heroicon-o-sparkles')
                                    ->tooltip('Yeni benzersiz kod üret')
                                    ->action(fn (Set $set) => $set('code', ReferralCode::generateUniqueCode()))
                            )
                            ->helperText('Otomatik büyük harfe çevrilir. Örn: ALAZ-AYSE veya ALAZ-7K3M9X'),

                        Select::make('scope')
                            ->label('Geçerli Kapsam')
                            ->options(ReferralScope::class)
                            ->default(ReferralScope::All)
                            ->required(),

                        TextInput::make('owner_name')
                            ->label('Referans Sahibi (Ad Soyad)')
                            ->required()
                            ->maxLength(150),

                        TextInput::make('owner_company')
                            ->label('Klinik / Petshop / İşletme Adı')
                            ->maxLength(150),

                        TextInput::make('owner_email')
                            ->label('E-posta')
                            ->email()
                            ->maxLength(150),

                        TextInput::make('owner_phone')
                            ->label('Telefon')
                            ->maxLength(40),
                    ]),

                Section::make('İndirim & Komisyon Oranları')
                    ->columns(2)
                    ->schema([
                        Select::make('discount_type')
                            ->label('Müşteri İndirim Türü')
                            ->options(ReferralRewardType::class)
                            ->default(ReferralRewardType::Percent)
                            ->required(),

                        TextInput::make('discount_value')
                            ->label('Müşteri İndirim Değeri')
                            ->numeric()
                            ->minValue(0)
                            ->default(10)
                            ->required()
                            ->helperText('Yüzde seçiliyse % oranı (örn. 10), sabit tutar seçiliyse TL tutarı.'),

                        Select::make('commission_type')
                            ->label('Referans Sahibi Komisyon Türü')
                            ->options(ReferralRewardType::class)
                            ->default(ReferralRewardType::Percent)
                            ->required(),

                        TextInput::make('commission_value')
                            ->label('Referans Sahibi Komisyon Değeri')
                            ->numeric()
                            ->minValue(0)
                            ->default(10)
                            ->required()
                            ->helperText('Satışa dönen taleplerde hak edilecek komisyon oranı veya sabit TL tutarı.'),
                    ]),

                Section::make('Limit, Süre & Paylaşım Ayarları')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('max_uses')
                            ->label('Maksimum Kullanım Limiti')
                            ->numeric()
                            ->minValue(1)
                            ->nullable()
                            ->placeholder('Sınırsız'),

                        DateTimePicker::make('expires_at')
                            ->label('Son Geçerlilik Tarihi')
                            ->nullable(),

                        Textarea::make('whatsapp_template')
                            ->label('Özel WhatsApp Paylaşım Mesajı (Opsiyonel)')
                            ->rows(3)
                            ->placeholder('Boş bırakılırsa otomatik paylaşım mesajı üretilir. Değişkenler: {code}, {discount}, {link}, {klinik_link}, {petshop_link}')
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('İç Notlar')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Müşteri Paneli API Entegrasyonu & Paylaşım Linkleri')
                    ->description('Klinik veya Petshop müşteri panelindeki Referans Sayfası bu API Token ile verileri otomatik çeker.')
                    ->columns(2)
                    ->visible(fn (?ReferralCode $record): bool => $record !== null)
                    ->schema([
                        TextInput::make('api_token')
                            ->label('Müşteri Paneli API Token (Bearer)')
                            ->readOnly()
                            ->copyable()
                            ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px;'])
                            ->suffixAction(
                                Action::make('regenerate_token')
                                    ->icon('heroicon-o-arrow-path')
                                    ->tooltip('API Token yenile (eski token geçersiz olur)')
                                    ->requiresConfirmation()
                                    ->action(fn (Set $set) => $set('api_token', ReferralCode::generateApiToken()))
                            )
                            ->columnSpanFull(),

                        Placeholder::make('share_link_preview')
                            ->label('Hazır Paylaşım Linki')
                            ->content(fn (?ReferralCode $record): string => $record ? $record->shareUrls()['default_url'] : '—'),

                        Placeholder::make('api_endpoint_preview')
                            ->label('Panel API Endpoint')
                            ->content(fn (): string => rtrim((string) config('app.url', url('/')), '/').'/api/v1/referrals/me'),

                        Placeholder::make('whatsapp_preview')
                            ->label('WhatsApp Paylaşım Metni Önizleme')
                            ->content(fn (?ReferralCode $record): string => $record ? $record->whatsappMessage() : '—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kod')
                    ->badge()
                    ->color('primary')
                    ->copyable()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('owner_name')
                    ->label('Referans Sahibi')
                    ->searchable()
                    ->description(fn (ReferralCode $record): string => $record->owner_company ?: ($record->owner_email ?: '')),

                TextColumn::make('scope')
                    ->label('Kapsam')
                    ->badge()
                    ->sortable(),

                TextColumn::make('discount_value')
                    ->label('İndirim')
                    ->state(fn (ReferralCode $record): string => $record->discountLabel()),

                TextColumn::make('commission_value')
                    ->label('Komisyon')
                    ->state(fn (ReferralCode $record): string => $record->commissionLabel()),

                TextColumn::make('clicks_count')
                    ->label('Tıklama')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('uses_count')
                    ->label('Kullanım')
                    ->state(fn (ReferralCode $record): string => $record->max_uses !== null
                        ? "{$record->uses_count} / {$record->max_uses}"
                        : (string) $record->uses_count)
                    ->sortable(),

                TextColumn::make('earned_commission')
                    ->label('Hak Edilen Komisyon')
                    ->state(function (ReferralCode $record): string {
                        $total = (float) $record->usages()
                            ->whereIn('referral_status', [
                                ReferralUsageStatus::Converted->value,
                                ReferralUsageStatus::Paid->value,
                            ])
                            ->sum('commission_amount');

                        return number_format($total, 2, ',', '.').' TL';
                    }),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('expires_at')
                    ->label('Bitiş')
                    ->dateTime('d.m.Y')
                    ->placeholder('Süresiz')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('scope')
                    ->label('Kapsam')
                    ->options(ReferralScope::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            UsagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferralCodes::route('/'),
            'create' => Pages\CreateReferralCode::route('/create'),
            'edit' => Pages\EditReferralCode::route('/{record}/edit'),
        ];
    }
}
