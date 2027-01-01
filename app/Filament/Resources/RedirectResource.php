<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RedirectResource\Pages;
use App\Models\Redirect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-uturn-right';

    protected static ?string $navigationGroup = 'Configuración';

    protected static ?string $modelLabel = 'Redirección SEO';

    protected static ?string $pluralModelLabel = 'Redirecciones SEO';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('from_path')
                    ->label('Ruta origen (ej. /antiguo-slug)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('to_path')
                    ->label('Destino (ej. /nuevo-slug o URL)')
                    ->required()
                    ->maxLength(255),
                Select::make('status_code')
                    ->label('Código HTTP')
                    ->options([
                        301 => '301 Permanente',
                        302 => '302 Temporal',
                    ])
                    ->default(301)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Activa')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('from_path')
                    ->label('Origen')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('to_path')
                    ->label('Destino')
                    ->searchable(),
                TextColumn::make('status_code')
                    ->label('Código')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('Activa')
                    ->boolean(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListRedirects::route('/'),
            'create' => Pages\CreateRedirect::route('/create'),
            'edit'   => Pages\EditRedirect::route('/{record}/edit'),
        ];
    }
}

