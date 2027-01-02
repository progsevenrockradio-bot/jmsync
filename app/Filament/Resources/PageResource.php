<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationGroup = 'Contenido';

    protected static ?string $modelLabel = 'Página y SEO';

    protected static ?string $pluralModelLabel = 'Páginas y SEO';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Contenido de la Página')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título interno')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, \Filament\Forms\Set $set) =>
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabled(fn (?Page $record): bool => $record !== null && in_array($record->slug, ['home', 'servicios', 'portfolio', 'blog', 'contacto', 'aviso-legal', 'politica-privacidad', 'politica-cookies', 'home-en', 'services', 'portfolio-en', 'blog-en', 'contact', 'legal-notice', 'privacy-policy', 'cookies-policy'], true))
                            ->maxLength(255),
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
                            ->helperText('Mismo identificador en ES y EN para enlazar traducciones (ej. home, services, legal-notice).')
                            ->maxLength(100),
                        Select::make('status')
                            ->label('Estado')
                            ->options([
                                'draft'     => 'Borrador',
                                'published' => 'Publicado',
                            ])
                            ->default('draft')
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación'),
                        TextInput::make('hero_title')
                            ->label('Titular principal (H1)')
                            ->maxLength(255),
                        Textarea::make('hero_subtitle')
                            ->label('Subtítulo / Introducción')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('body')
                            ->label('Cuerpo de la página')
                            ->rows(8)
                            ->columnSpanFull(),
                        KeyValue::make('content_blocks')
                            ->label('Bloques editables (Home / Sobre mí / CTAs)')
                            ->keyLabel('Clave del bloque')
                            ->valueLabel('Texto')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('SEO y Redes Sociales')
                    ->schema([
                        Toggle::make('is_indexable')
                            ->label('Indexable en buscadores (index, follow)')
                            ->default(true),
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(160),
                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(320)
                            ->columnSpanFull(),
                        TextInput::make('og_title')
                            ->label('Título Open Graph')
                            ->maxLength(160),
                        Textarea::make('og_description')
                            ->label('Descripción Open Graph')
                            ->rows(2)
                            ->maxLength(320),
                        FileUpload::make('og_image')
                            ->label('Imagen Open Graph')
                            ->image()
                            ->directory('seo'),
                        TextInput::make('canonical_url')
                            ->label('Canonical URL (opcional)')
                            ->url()
                            ->maxLength(255),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Página')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('locale')
                    ->label('Idioma')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'en' ? 'info' : 'gray')
                    ->sortable(),
                TextColumn::make('translation_group')
                    ->label('Grupo')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'warning'),
                IconColumn::make('is_indexable')
                    ->label('Indexable')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime()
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
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}

