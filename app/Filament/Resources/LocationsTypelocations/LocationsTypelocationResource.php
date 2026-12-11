<?php
namespace App\Filament\Resources\LocationsTypelocations;

use App\Filament\Resources\LocationsTypelocations\Pages\CreateLocationsTypelocation;
use App\Filament\Resources\LocationsTypelocations\Pages\EditLocationsTypelocation;
use App\Filament\Resources\LocationsTypelocations\Pages\ListLocationsTypelocations;
use App\Models\LocationsTypelocation;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsTypelocationResource extends Resource
{
    protected static ?string $model = LocationsTypelocation::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Locations';

    protected static ?string $navigationLabel = 'Typy prevádzky';

    protected static ?string $modelLabel = 'Typ prevádzky';

    protected static ?string $pluralModelLabel = 'Typy prevádzky';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Typ prevádzky')
                ->required()
                ->maxLength(100),

            Textarea::make('description')
                ->label('Popis')
                ->maxLength(250)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Typ prevádzky')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Popis')
                    ->limit(100)
                    ->searchable(),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocationsTypelocations::route('/'),
            'create' => CreateLocationsTypelocation::route('/create'),
            'edit' => EditLocationsTypelocation::route('/{record}/edit'),
        ];
    }
}
