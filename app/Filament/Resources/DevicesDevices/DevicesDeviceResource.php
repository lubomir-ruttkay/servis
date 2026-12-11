<?php

namespace App\Filament\Resources\DevicesDevices;

use App\Filament\Resources\DevicesDevices\Pages\CreateDevicesDevice;
use App\Filament\Resources\DevicesDevices\Pages\EditDevicesDevice;
use App\Filament\Resources\DevicesDevices\Pages\ListDevicesDevices;
use App\Models\DevicesDevice;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DevicesDeviceResource extends Resource
{
    protected static ?string $model = DevicesDevice::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Devices';

    protected static ?string $navigationLabel = 'Zariadenia';

    protected static ?string $modelLabel = 'Zariadenie';

    protected static ?string $pluralModelLabel = 'Zariadenia';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                Select::make('location_id')
                    ->label('Prevádzka')
                    ->relationship('locations_location', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('device_type_id')
                    ->label('Typ zariadenia')
                    ->relationship('devices_devicetype', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('serial_number')
                    ->label('Sériové číslo')
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),

                TextInput::make('short_name')
                    ->label('Krátke označenie')
                    ->maxLength(100),

                TextInput::make('ccs_id')
                    ->label('ID v CCS')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('cabinet')
                    ->label('Kabinet')
                    ->maxLength(100),

                TextInput::make('ip')
                    ->label('IP')
                    ->maxLength(100),

                Toggle::make('deleted')
                    ->label('Zmazané')
                    ->default(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial_number')
                    ->label('Sériové číslo')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('devices_devicetype.name')
                    ->label('Typ zariadenia')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('locations_location.name')
                    ->label('Prevádzka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('short_name')
                    ->label('Krátke označenie')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('cabinet')
                    ->label('Kabinet')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ip')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('deleted')
                    ->label('Zmazané')
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('deleted')
                    ->label('Zmazané'),

                SelectFilter::make('cabinet')
                    ->label('Kabinet')
                    ->options(fn (): array => DevicesDevice::query()
                        ->whereNotNull('cabinet')
                        ->where('cabinet', '!=', '')
                        ->distinct()
                        ->orderBy('cabinet')
                        ->pluck('cabinet', 'cabinet')
                        ->all())
                    ->searchable(),
            ])
            ->defaultSort('serial_number');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDevicesDevices::route('/'),
            'create' => CreateDevicesDevice::route('/create'),
            'edit' => EditDevicesDevice::route('/{record}/edit'),
        ];
    }
}