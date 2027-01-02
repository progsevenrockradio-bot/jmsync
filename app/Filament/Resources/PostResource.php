<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Contenido';

    protected static ?string $modelLabel = 'Entrada de Blog';

    protected static ?string $pluralModelLabel = 'Entradas de Blog';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, \Filament\Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Textarea::make('excerpt')
                            ->label('Extracto / Copia corta')
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Contenido del Artículo')
                            ->columnSpanFull(),
                    ])->columnSpan(2),

                Group::make()
                    ->schema([
                        Card::make()
                            ->schema([
                                Select::make('locale')
                                    ->label('Idioma')
                                    ->options([
                                        'es' => 'Español (es)',
                                        'en' => 'English (en)',
                                    ])
                                    ->default('es')
                                    ->required(),
                                TextInput::make('translation_group')
                                    ->label('Grupo de traducción')
                                    ->helperText('Mismo identificador en ES y EN para enlazar la misma entrada.')
                                    ->maxLength(100),
                                Toggle::make('published')
                                    ->label('Publicado')
                                    ->default(true),
                                DateTimePicker::make('published_at')
                                    ->label('Fecha de Publicación'),
                                TextInput::make('reading_time')
                                    ->label('Tiempo de lectura (min)')
                                    ->numeric()
                                    ->default(1),
                            ]),

                        Card::make()
                            ->schema([
                                Select::make('category_id')
                                    ->label('Categoría')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload(),
                                Select::make('user_id')
                                    ->label('Autor')
                                    ->relationship('author', 'name')
                                    ->default(fn() => auth()->id())
                                    ->required(),
                                TagsInput::make('tags')
                                    ->label('Etiquetas'),
                            ]),

                        Card::make()
                            ->schema([
                                FileUpload::make('featured_image')
                                    ->label('Imagen Destacada')
                                    ->image()
                                    ->directory('blog'),
                            ]),

                        Card::make('SEO y Redes Sociales')
                            ->schema([
                                Toggle::make('meta.is_indexable')
                                    ->label('Indexable en buscadores')
                                    ->default(true),
                                TextInput::make('meta.meta_title')
                                    ->label('Meta Title')
                                    ->maxLength(160),
                                Textarea::make('meta.meta_description')
                                    ->label('Meta Description')
                                    ->rows(3)
                                    ->maxLength(320),
                                TextInput::make('meta.og_title')
                                    ->label('Título Open Graph')
                                    ->maxLength(160),
                                Textarea::make('meta.og_description')
                                    ->label('Descripción Open Graph')
                                    ->rows(2)
                                    ->maxLength(320),
                                FileUpload::make('meta.og_image')
                                    ->label('Imagen Open Graph')
                                    ->image()
                                    ->directory('seo'),
                                TextInput::make('meta.canonical_url')
                                    ->label('Canonical URL (opcional)')
                                    ->url(),
                            ]),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Imagen'),
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('locale')
                    ->label('Idioma')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'en' ? 'info' : 'gray')
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge()
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Autor')
                    ->sortable(),
                ToggleColumn::make('published')
                    ->label('Publicado'),
                TextColumn::make('published_at')
                    ->label('Publicado el')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('locale')
                    ->label('Idioma')
                    ->options([
                        'es' => 'Español (es)',
                        'en' => 'English (en)',
                    ]),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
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
