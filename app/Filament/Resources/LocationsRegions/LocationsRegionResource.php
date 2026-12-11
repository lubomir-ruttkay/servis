<?php

namespace App\Filament\Resources\LocationsRegions;

use App\Filament\Resources\LocationsRegions\Pages\CreateLocationsRegion;
use App\Filament\Resources\LocationsRegions\Pages\EditLocationsRegion;
use App\Filament\Resources\LocationsRegions\Pages\ListLocationsRegions;
use App\Models\LocationsRegion;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsRegionResource extends Resource
{
    protected static ?string $model = LocationsRegion::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Locations';

    protected static ?string $navigationLabel = 'Okresy';

    protected static ?string $modelLabel = 'Okres';

    protected static ?string $pluralModelLabel = 'Okresy';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Názov okresu')
                    ->required()
                    ->maxLength(100),

                TextInput::make('short_name')
                    ->label('Skratka okresu')
                    ->required()
                    ->maxLength(100),

                TextInput::make('map_x')
                    ->label('X súradnica mapy')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('map_y')
                    ->label('Y súradnica mapy')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Názov okresu')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('short_name')
                    ->label('Skratka okresu')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('map_x')
                    ->label('X súradnica')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('map_y')
                    ->label('Y súradnica')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocationsRegions::route('/'),
            'create' => CreateLocationsRegion::route('/create'),
            'edit' => EditLocationsRegion::route('/{record}/edit'),
        ];
    }
}
