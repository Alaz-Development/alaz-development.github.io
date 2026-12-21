<?php

namespace App\Filament\Resources;

use App\Enums\AppStage;
use App\Filament\Resources\AppItemResource\Pages;
use App\Models\AppItem;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class AppItemResource extends Resource
{
    protected static ?string $model = AppItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-device-phone-mobile';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik Yönetimi';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Uygulama';

    protected static ?string $pluralModelLabel = 'Uygulamalar';

    protected static ?string $navigationLabel = 'Uygulamalar';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Temel Bilgiler')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Uygulama Adı')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->maxLength(150),

                        TextInput::make('slug')
                            ->label('Kısa Kod (Slug / Anchor)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(150),

                        TextInput::make('tagline')
                            ->label('Kısa Açıklama (Kart Özeti)')
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),

                        FileUpload::make('logo')
                            ->label('Uygulama Logosu')
                            ->image()
                            ->disk('public')
                            ->directory('apps')
                            ->imageEditor()
                            ->helperText('Mevcut uygulama logoları assets/img/ üzerinden okunur; yeni yüklediğiniz logolar otomatik kullanılır.'),

                        CheckboxList::make('platforms')
                            ->label('Platformlar')
                            ->options([
                                'android' => 'Android',
                                'ios' => 'iOS',
                                'web' => 'Web',
                                'desktop' => 'Masaüstü',
                            ])
                            ->columns(2),

                        TextInput::make('platform_label')
                            ->label('Platform Etiketi (Opsiyonel)')
                            ->placeholder('Örn: Android ve iOS')
                            ->helperText('Boş bırakılırsa seçilen platformlardan otomatik oluşturulur.'),

                        TextInput::make('version')
                            ->label('Güncel Sürüm')
                            ->placeholder('Örn: 1.4.0')
                            ->maxLength(32),
                    ]),

                Section::make('İlerleme Durumu & Geliştirme Aşaması')
                    ->description('Araştırma, kapalı test veya yayında gibi aşama bilgisi ve yüzdelik ilerleme çubuğu sitede görünür.')
                    ->columns(2)
                    ->schema([
                        Select::make('stage')
                            ->label('Geliştirme Aşaması')
                            ->options(AppStage::class)
                            ->default(AppStage::Live)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (mixed $state, Set $set): void {
                                $stage = $state instanceof AppStage ? $state : AppStage::tryFrom((string) $state);
                                if ($stage !== null) {
                                    $set('progress', $stage->defaultProgress());
                                }
                            }),

                        TextInput::make('progress')
                            ->label('İlerleme Yüzdesi (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->default(100)
                            ->required(),

                        Textarea::make('changelog')
                            ->label('Son Sürüm Notu / Değişiklik Günlüğü')
                            ->rows(3)
                            ->placeholder('Örn: v1.4 ile yeni hatırlatma bildirimleri ve performans iyileştirmeleri eklendi.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Mağaza ve Özel Bağlantılar')
                    ->description('Her bağlantıyı tek tek aktif veya pasif yapabilirsiniz.')
                    ->schema([
                        Repeater::make('links')
                            ->label('Bağlantılar')
                            ->schema([
                                Select::make('type')
                                    ->label('Tür')
                                    ->options([
                                        'google_play' => 'Google Play',
                                        'app_store' => 'App Store',
                                        'web' => 'Web Sitesi',
                                        'test' => 'Test / Beta Linki',
                                        'other' => 'Diğer',
                                    ])
                                    ->default('google_play')
                                    ->required(),
                                TextInput::make('label')
                                    ->label('Buton Metni')
                                    ->placeholder('Google Play')
                                    ->required(),
                                TextInput::make('url')
                                    ->label('URL')
                                    ->url()
                                    ->required()
                                    ->columnSpan(2),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->inline(false),
                            ])
                            ->columns(5)
                            ->addActionLabel('Yeni Link Ekle')
                            ->reorderable()
                            ->collapsible(),
                    ]),

                Section::make('Yasal Sayfalar & Görünürlük')
                    ->columns(2)
                    ->schema([
                        Select::make('privacy_page_slug')
                            ->label('Gizlilik Sözleşmesi Sayfası')
                            ->options(fn (): array => Page::query()->orderBy('title')->pluck('title', 'slug')->all())
                            ->searchable()
                            ->nullable(),

                        Select::make('terms_page_slug')
                            ->label('Kullanım Koşulları Sayfası')
                            ->options(fn (): array => Page::query()->orderBy('title')->pluck('title', 'slug')->all())
                            ->searchable()
                            ->nullable(),

                        Toggle::make('is_active')
                            ->label('Sitede Yayında (Aktif)')
                            ->default(true),

                        Toggle::make('is_featured')
                            ->label('Öne Çıkan (Büyük Kart)')
                            ->default(false),

                        Toggle::make('show_in_orbit')
                            ->label('Ana Sayfa Hero Yörüngesinde Göster')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),

                        RichEditor::make('description')
                            ->label('Detaylı Açıklama (Opsiyonel)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_url')
                    ->label('Logo')
                    ->circular()
                    ->size(40),
                TextColumn::make('name')
                    ->label('Uygulama')
                    ->searchable()
                    ->sortable()
                    ->description(fn (AppItem $record): string => $record->computed_platform_label ?: ''),
                TextColumn::make('stage')
                    ->label('Aşama')
                    ->badge()
                    ->sortable(),
                TextColumn::make('progress')
                    ->label('İlerleme')
                    ->suffix('%')
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 100 => 'success',
                        $state >= 70 => 'info',
                        $state >= 40 => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('version')
                    ->label('Sürüm')
                    ->placeholder('—')
                    ->toggleable(),
                ToggleColumn::make('is_active')
                    ->label('Aktif'),
                IconColumn::make('is_featured')
                    ->label('Öne Çıkan')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('sort_order')
                    ->label('Sıra')
                    ->sortable(),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppItems::route('/'),
            'create' => Pages\CreateAppItem::route('/create'),
            'edit' => Pages\EditAppItem::route('/{record}/edit'),
        ];
    }
}
