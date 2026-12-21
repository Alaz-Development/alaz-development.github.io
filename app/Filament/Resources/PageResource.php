<?php

namespace App\Filament\Resources;

use App\Enums\PageType;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik Yönetimi';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Sayfa / Sözleşme';

    protected static ?string $pluralModelLabel = 'Sayfalar & Sözleşmeler';

    protected static ?string $navigationLabel = 'Sayfalar & Sözleşmeler';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sayfa Bilgileri')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Başlık')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->maxLength(200),

                        TextInput::make('slug')
                            ->label('URL Adresi (Slug)')
                            ->prefix('/')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('Mevcut mağaza linklerini bozmamak için uygulama sözleşmelerinin slug değerlerini değiştirmeyin.')
                            ->maxLength(200),

                        Select::make('type')
                            ->label('Sayfa Türü')
                            ->options(PageType::class)
                            ->default(PageType::Custom)
                            ->required(),

                        Select::make('app_id')
                            ->label('Bağlı Uygulama (Opsiyonel)')
                            ->relationship('appItem', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TextInput::make('subtitle')
                            ->label('Alt Başlık / Kısa Açıklama')
                            ->maxLength(500)
                            ->columnSpanFull(),

                        TextInput::make('last_updated_label')
                            ->label('Son Güncelleme Etiketi')
                            ->placeholder('Örn: 21 Aralık 2026')
                            ->maxLength(100),

                        TextInput::make('sort_order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),

                        RichEditor::make('content')
                            ->label('Sayfa İçeriği')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('pages/attachments')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Menü & Görünürlük')
                    ->columns(4)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Yayında')
                            ->default(true),
                        Toggle::make('show_in_header')
                            ->label('Üst Menüde Göster')
                            ->default(false),
                        Toggle::make('show_in_footer')
                            ->label('Footer\'da Göster')
                            ->default(false),
                        Select::make('footer_group')
                            ->label('Footer Sütunu')
                            ->options([
                                'pages' => 'Sayfalar',
                                'legal' => 'Yasal',
                            ])
                            ->default('pages'),
                    ]),

                Section::make('SEO & JSON-LD')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Başlık (Title)')
                            ->maxLength(255),
                        FileUpload::make('og_image')
                            ->label('OG Paylaşım Görseli')
                            ->image()
                            ->disk('public')
                            ->directory('seo'),
                        Textarea::make('meta_description')
                            ->label('Meta Açıklama (Description)')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('json_ld')
                            ->label('Özel JSON-LD (Opsiyonel)')
                            ->rows(4)
                            ->placeholder('{"@context": "https://schema.org", ...}')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('URL')
                    ->prefix('/')
                    ->fontFamily('mono')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('type')
                    ->label('Tür')
                    ->badge()
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Yayında')
                    ->boolean(),
                IconColumn::make('show_in_footer')
                    ->label('Footer')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Güncelleme')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Sayfa Türü')
                    ->options(PageType::class),
            ])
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
