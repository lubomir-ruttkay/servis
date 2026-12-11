<?php

namespace App\Filament\Resources\HistoryDevicehistories;

use App\Filament\Resources\HistoryDevicehistories\Pages\CreateHistoryDevicehistory;
use App\Filament\Resources\HistoryDevicehistories\Pages\EditHistoryDevicehistory;
use App\Filament\Resources\HistoryDevicehistories\Pages\ListHistoryDevicehistories;
use App\Models\HistoryDevicehistory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HistoryDevicehistoryResource extends Resource
{
    protected static ?string $model = HistoryDevicehistory::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Zmeny';

    protected static ?string $navigationLabel = 'Histórie zariadenia';

    protected static ?string $modelLabel = 'História zariadenia';

    protected static ?string $pluralModelLabel = 'Histórie zariadenia';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                DateTimePicker::make('created')
                    ->label('Vytvorené')
                    ->disabled(),

                Select::make('device_id')
                    ->label('Zariadenie')
                    ->relationship('devices_device', 'id')
                    ->searchable()
                    ->preload(),

                Select::make('service_id')
                    ->label('Servis')
                    ->relationship('services_service', 'id')
                    ->searchable()
                    ->preload(),

                Select::make('user_id')
                    ->label('Používateľ')
                    ->relationship('users_user', 'username')
                    ->searchable()
                    ->preload(),

                TextInput::make('ip')
                    ->label('IP')
                    ->maxLength(100),

                TextInput::make('action')
                    ->label('Akcia')
                    ->maxLength(200)
                    ->columnSpanFull(),

                Textarea::make('note')
                    ->label('Poznámka')
                    ->rows(3)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created')
                    ->label('Vytvorené')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable(),

                TextColumn::make('devices_device.id')
                    ->label('Zariadenie #')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('users_user.username')
                    ->label('Používateľ')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('service.id')
                    ->label('Servis #')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('action')
                    ->label('Akcia')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ip')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHistoryDevicehistories::route('/'),
            'create' => CreateHistoryDevicehistory::route('/create'),
            'edit' => EditHistoryDevicehistory::route('/{record}/edit'),
        ];
    }
}