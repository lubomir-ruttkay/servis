<?php

namespace App\Filament\Resources\ServicesServicestatuses;

use App\Filament\Resources\ServicesServicestatuses\Pages\CreateServicesServicestatus;
use App\Filament\Resources\ServicesServicestatuses\Pages\EditServicesServicestatus;
use App\Filament\Resources\ServicesServicestatuses\Pages\ListServicesServicestatuses;
use App\Models\ServicesServicestatus;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use BackedEnum;

class ServicesServicestatusResource extends Resource
{
    protected static ?string $model = ServicesServicestatus::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Services';

    protected static ?string $navigationLabel = 'Stavy poruchy';

    protected static ?string $modelLabel = 'Stav poruchy';

    protected static ?string $pluralModelLabel = 'Stavy poruchy';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Typ')
                    ->required()
                    ->maxLength(100),

                TextInput::make('full_name')
                    ->label('Zobrazovací názov')
                    ->required()
                    ->maxLength(100),

                Toggle::make('visible')
                    ->label('Viditeľný'),

                Toggle::make('ended')
                    ->label('Ukončený'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Typ')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('full_name')
                    ->label('Zobrazovací názov')
                    ->sortable()
                    ->searchable(),

                IconColumn::make('visible')
                    ->label('Viditeľný')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('ended')
                    ->label('Ukončený')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('id');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServicesServicestatuses::route('/'),
            'create' => CreateServicesServicestatus::route('/create'),
            'edit' => EditServicesServicestatus::route('/{record}/edit'),
        ];
    }
}