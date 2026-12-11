<?php

namespace App\Filament\Resources\MonitoringMonitoringrecords;

use App\Filament\Resources\MonitoringMonitoringrecords\Pages\CreateMonitoringMonitoringrecord;
use App\Filament\Resources\MonitoringMonitoringrecords\Pages\EditMonitoringMonitoringrecord;
use App\Filament\Resources\MonitoringMonitoringrecords\Pages\ListMonitoringMonitoringrecords;
use App\Models\MonitoringMonitoringrecord;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MonitoringMonitoringrecordResource extends Resource
{
    protected static ?string $model = MonitoringMonitoringrecord::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?string $navigationLabel = 'Záznamy monitoringu';

    protected static ?string $modelLabel = 'Záznam monitoringu';

    protected static ?string $pluralModelLabel = 'Záznamy monitoringu';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Prevádzka a sieť')
                ->schema([
                    Grid::make(2)->schema([
                        Select::make('location_id')
                            ->label('Prevádzka')
                            ->relationship('location', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),

                        DateTimePicker::make('modified')
                            ->label('Zmenené')
                            ->disabled(),

                        TextInput::make('uptime')
                            ->label('Uptime')
                            ->maxLength(100),

                        TextInput::make('ping')
                            ->label('Ping na centrálu')
                            ->numeric(),
                    ]),
                ]),

            Section::make('Hardvér a NXCS')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('pc_model')
                            ->label('Model PC')
                            ->maxLength(100),

                        TextInput::make('pc_serial')
                            ->label('SN PC')
                            ->maxLength(100),

                        TextInput::make('nxcs_version')
                            ->label('Verzia NXCS')
                            ->maxLength(100),

                        TextInput::make('queues_count')
                            ->label('Počet queues')
                            ->numeric()
                            ->default(0),
                    ]),
                ]),

            Section::make('Zálohy')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('backup_cashdesk')
                            ->label('Backup cashdesk')
                            ->maxLength(100),

                        TextInput::make('backup_disk')
                            ->label('Backup disk')
                            ->maxLength(100),

                        TextInput::make('backup_flashdisk')
                            ->label('Backup flashdisk')
                            ->maxLength(100),
                    ]),
                ]),

            Section::make('UPS a disky')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('ups_server_status')
                            ->label('Status UPS server')
                            ->maxLength(100),

                        TextInput::make('ups_atm_status')
                            ->label('Status UPS atm')
                            ->maxLength(100),

                        TextInput::make('ups_server_temp')
                            ->label('Teplota UPS server')
                            ->numeric(),

                        TextInput::make('ups_atm_temp')
                            ->label('Teplota UPS atm')
                            ->numeric(),

                        TextInput::make('hdd_df')
                            ->label('Disk space')
                            ->maxLength(100),

                        TextInput::make('hdd_raid')
                            ->label('Raid status')
                            ->maxLength(100),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('modified')
                    ->label('Zmenené')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable(),

                TextColumn::make('location.name')
                    ->label('Prevádzka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ping')
                    ->label('Ping')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('uptime')
                    ->label('Uptime')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('nxcs_version')
                    ->label('NXCS')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('hdd_raid')
                    ->label('RAID')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('modified', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonitoringMonitoringrecords::route('/'),
            'create' => CreateMonitoringMonitoringrecord::route('/create'),
            'edit' => EditMonitoringMonitoringrecord::route('/{record}/edit'),
        ];
    }
}
