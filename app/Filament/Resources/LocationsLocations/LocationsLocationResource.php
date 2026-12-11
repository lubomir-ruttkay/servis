<?php
namespace App\Filament\Resources\LocationsLocations;

use App\Filament\Resources\LocationsLocations\Pages\CreateLocationsLocation;
use App\Filament\Resources\LocationsLocations\Pages\EditLocationsLocation;
use App\Filament\Resources\LocationsLocations\Pages\ListLocationsLocations;
use App\Models\LocationsLocation;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LocationsLocationResource extends Resource
{
    protected static ?string $model = LocationsLocation::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Locations';

    protected static ?string $navigationLabel = 'Prevádzky';

    protected static ?string $modelLabel = 'Prevádzku';

    protected static ?string $pluralModelLabel = 'Prevádzky';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Systémové údaje a identifikátory')
                ->schema([
                    Grid::make(3)->schema([
                        Select::make('operator_id')
                            ->label('Operátor')
                            ->relationship('locations_operator', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('location_type_id')
                            ->label('Typ prevádzky')
                            ->relationship('locations_typelocation', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('vnt_code')
                            ->label('VNT kód')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        TextInput::make('financial_code')
                            ->label('Finančný kód')
                            ->maxLength(100),

                        TextInput::make('ccs_id')
                            ->label('ID v CCS')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        TextInput::make('electron_id')
                            ->label('ID v Electrone')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        TextInput::make('cr_id')
                            ->label('ID v centrálnom registri')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        TextInput::make('ip')
                            ->label('IP')
                            ->maxLength(100),

                        TextInput::make('connect')
                            ->label('Linka')
                            ->maxLength(100),
                    ]),

                    Grid::make(2)->schema([
                        Toggle::make('pos')
                            ->label('POS terminál')
                            ->default(false),

                        Toggle::make('ended')
                            ->label('Ukončená prevádzka')
                            ->default(false),
                    ]),
                ]),

            Section::make('Základné údaje a adresa')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Názov')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('street')
                            ->label('Ulica')
                            ->maxLength(100),

                        TextInput::make('city')
                            ->label('Mesto')
                            ->maxLength(100),

                        Select::make('region_id')
                            ->label('Okres')
                            ->relationship('locations_region', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('service_zone_id')
                            ->label('Servisný rajón')
                            ->relationship('locations_servicezone', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('lat')
                            ->label('Latitude')
                            ->numeric(),

                        TextInput::make('lng')
                            ->label('Longitude')
                            ->numeric(),
                    ]),
                ]),

            Section::make('Doplňujúce údaje')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('contact')
                            ->label('Kontakt')
                            ->maxLength(100),

                        TextInput::make('phone')
                            ->label('Pevná linka')
                            ->tel()
                            ->maxLength(100),

                        TextInput::make('opening_hours')
                            ->label('Otváracie hodiny')
                            ->maxLength(200),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vnt_code')
                    ->label('VNT kód')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Názov')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('street')
                    ->label('Ulica')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('city')
                    ->label('Mesto')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('locations_region.name')
                    ->label('Okres')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('contact')
                    ->label('Kontakt')
                    ->searchable(),

                TextColumn::make('locations_operator.name')
                    ->label('Operátor')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('locations_typelocation.name')
                    ->label('Typ prevádzky')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('ended')
                    ->label('Ukončená')
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('operator')
                    ->label('Operátor')
                    ->relationship('locations_operator', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('location_type')
                    ->label('Typ prevádzky')
                    ->relationship('locations_typelocation', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('ended')
                    ->label('Ukončená prevádzka'),
            ])
            ->defaultSort('vnt_code');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocationsLocations::route('/'),
            'create' => CreateLocationsLocation::route('/create'),
            'edit' => EditLocationsLocation::route('/{record}/edit'),
        ];
    }
}

