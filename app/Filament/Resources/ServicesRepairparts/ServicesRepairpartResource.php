<?php

namespace App\Filament\Resources\ServicesRepairparts;

use App\Filament\Resources\ServicesRepairparts\Pages\CreateServicesRepairpart;
use App\Filament\Resources\ServicesRepairparts\Pages\EditServicesRepairpart;
use App\Filament\Resources\ServicesRepairparts\Pages\ListServicesRepairparts;
use App\Filament\Resources\ServicesRepairparts\Schemas\ServicesRepairpartForm;
use App\Filament\Resources\ServicesRepairparts\Tables\ServicesRepairpartsTable;
use App\Models\ServicesRepairpart;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class ServicesRepairpartResource extends Resource
{
    protected static ?string $model = ServicesRepairpart::class;

protected static string|\UnitEnum|null $navigationGroup = 'Services';

    protected static ?string $navigationLabel = 'Náhradné diely';

    protected static ?string $modelLabel = 'Náhradný diel';

    protected static ?string $pluralModelLabel = 'Náhradné diely';

    protected static ?int $navigationSort = 1;    

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Názov')
                ->required()
                ->maxLength(100),

            TextInput::make('ks')
                ->label('Kusov')
                ->numeric()
                ->default(0)
                ->minValue(0),

            Select::make('service_id')
                ->label('Servis')
                ->relationship('services_service', 'id')
                ->searchable()
                ->preload(),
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

                TextColumn::make('ks')
                    ->label('Kusov')
                    ->sortable(),

                TextColumn::make('services_service.id')
                    ->label('Servis #')
                    ->sortable()
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServicesRepairparts::route('/'),
            'create' => CreateServicesRepairpart::route('/create'),
            'edit' => EditServicesRepairpart::route('/{record}/edit'),
        ];
    }
}
