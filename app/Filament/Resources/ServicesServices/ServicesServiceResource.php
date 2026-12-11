<?php

namespace App\Filament\Resources\ServicesServices;

use App\Filament\Resources\ServicesServices\Pages\CreateServicesService;
use App\Filament\Resources\ServicesServices\Pages\EditServicesService;
use App\Filament\Resources\ServicesServices\Pages\ListServicesServices;
use App\Filament\Resources\ServicesServices\Schemas\ServicesServiceForm;
use App\Filament\Resources\ServicesServices\Tables\ServicesServicesTable;
use App\Models\ServicesService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class ServicesServiceResource extends Resource
{
    protected static ?string $model = ServicesService::class;
protected static string|\UnitEnum|null $navigationGroup = 'Services';

    protected static ?string $navigationLabel = 'Servisy';

    protected static ?string $modelLabel = 'Servis';

    protected static ?string $pluralModelLabel = 'Servisy';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Základné údaje servisu')
                ->schema([
                    Grid::make(2)->schema([
                        Select::make('service_status_id')
                            ->label('Status servisu')
                            ->relationship('services_servicestatus', 'full_name')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('location_id')
                            ->label('Prevádzka')
                            ->relationship('locations_location', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('device_id')
                            ->label('Zariadenie')
                            ->relationship('devices_device', 'id')
                            ->searchable()
                            ->preload(),

                        TextInput::make('serial_number')
                            ->label('Číslo prístroja')
                            ->maxLength(100),

                        TextInput::make('contact')
                            ->label('Kontakt')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('duration')
                            ->label('Dĺžka servisného zásahu (min)')
                            ->numeric()
                            ->default(0),

                        Select::make('group_id')
                            ->label('Určené pre skupinu')
                            ->relationship('users_group', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('user_id')
                            ->label('Vlastník servisu')
                            ->relationship('users_user', 'username')
                            ->searchable()
                            ->preload(),
                    ]),

                    Grid::make(2)->schema([
                        Toggle::make('hotline')
                            ->label('Pohotovostný servis'),

                        Toggle::make('ended')
                            ->label('Ukončený servis'),
                    ]),

                    Textarea::make('note')
                        ->label('Poznámka')
                        ->rows(3)
                        ->columnSpanFull(),

                    Textarea::make('note_service')
                        ->label('Poznámka k servisnému zásahu')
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
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                TextColumn::make('location.name')
                    ->label('Prevádzka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('serial_number')
                    ->label('Číslo prístroja')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('contact')
                    ->label('Kontakt')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('users_group.name')
                    ->label('Skupina')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('services_servicestatus.full_name')
                    ->label('Status')
                    ->sortable(),

                IconColumn::make('hotline')
                    ->label('Pohotovosť')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('ended')
                    ->label('Ukončený')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('created', 'desc');
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServicesServices::route('/'),
            'create' => CreateServicesService::route('/create'),
            'edit' => EditServicesService::route('/{record}/edit'),
        ];
    }
}
