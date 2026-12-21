<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik Yönetimi';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Blog Yazısı';

    protected static ?string $pluralModelLabel = 'Blog Yazıları';

    protected static ?string $navigationLabel = 'Blog Yazıları';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Yazı İçeriği')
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
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->label('URL (Slug)')
                            ->prefix('/blog/')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('post_category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TagsInput::make('tags')
                            ->label('Etiketler')
                            ->placeholder('Etiket ekleyip Enter\'a basın'),

                        Textarea::make('excerpt')
                            ->label('Kısa Özet')
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),

                        FileUpload::make('featured_image')
                            ->label('Kapak Görseli')
                            ->image()
                            ->disk('public')
                            ->directory('blog/covers')
                            ->imageEditor(),

                        TextInput::make('featured_image_alt')
                            ->label('Kapak Görseli Alt Metni (SEO)')
                            ->maxLength(255),

                        RichEditor::make('content')
                            ->label('İçerik (Resim ekleyebilirsiniz)')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('blog/content')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Yayınlama')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Yayında')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Öne Çıkan Yazı')
                            ->default(false),
                        DateTimePicker::make('published_at')
                            ->label('Yayın Tarihi')
                            ->default(now()),
                    ]),

                Section::make('SEO & JSON-LD')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Başlık')
                            ->maxLength(255),
                        FileUpload::make('og_image')
                            ->label('OG Görseli')
                            ->image()
                            ->disk('public')
                            ->directory('seo'),
                        Textarea::make('meta_description')
                            ->label('Meta Açıklama')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('json_ld')
                            ->label('Özel JSON-LD (Opsiyonel)')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Kapak')
                    ->disk('public')
                    ->square()
                    ->size(48),
                TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable()
                    ->limit(55),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->placeholder('—'),
                ToggleColumn::make('is_published')
                    ->label('Yayında'),
                IconColumn::make('is_featured')
                    ->label('Öne Çıkan')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('views_count')
                    ->label('Okunma')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Yayın Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('post_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
            ])
            ->defaultSort('published_at', 'desc')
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
