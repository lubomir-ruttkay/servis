<?php

namespace App\Filament\Resources\DevicesDevicetypes;

use App\Filament\Resources\DevicesDevicetypes\Pages\CreateDevicesDevicetype;
use App\Filament\Resources\DevicesDevicetypes\Pages\EditDevicesDevicetype;
use App\Filament\Resources\DevicesDevicetypes\Pages\ListDevicesDevicetypes;
use App\Models\DevicesDevicetype;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DevicesDevicetypeResource extends Resource
{
    protected static ?string $model = DevicesDevicetype::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Devices';

    protected static ?string $navigationLabel = 'Typy zariadení';

    protected static ?string $modelLabel = 'Typ zariadenia';

    protected static ?string $pluralModelLabel = 'Typy zariadení';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Názov')
                    ->required()
                    ->maxLength(100),

                TextInput::make('shortcut')
                    ->label('Skratka')
                    ->maxLength(100),

                TextInput::make('typ')
                    ->label('Typ')
                    ->maxLength(100),

                TextInput::make('ccs_type_id')
                    ->label('ID typu v CCS')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('description')
                    ->label('Popis')
                    ->maxLength(100)
                    ->columnSpanFull(),

                Select::make('groups')
                    ->label('Skupiny pre odosielanie informácií')
                    ->relationship('devices_devicetype_groups.devices_infogroup', 'name')
                    ->multiple()  
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Názov')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('shortcut')
                    ->label('Skratka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Popis')
                    ->searchable(),

                TextColumn::make('typ')
                    ->label('Typ')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ccs_type_id')
                    ->label('ID v CCS')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDevicesDevicetypes::route('/'),
            'create' => CreateDevicesDevicetype::route('/create'),
            'edit' => EditDevicesDevicetype::route('/{record}/edit'),
        ];
    }
}