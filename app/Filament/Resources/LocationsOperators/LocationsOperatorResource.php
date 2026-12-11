<?php
namespace App\Filament\Resources\LocationsOperators;

use App\Filament\Resources\LocationsOperators\Pages\CreateLocationsOperator;
use App\Filament\Resources\LocationsOperators\Pages\EditLocationsOperator;
use App\Filament\Resources\LocationsOperators\Pages\ListLocationsOperators;
use App\Models\LocationsOperator;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsOperatorResource extends Resource
{
    protected static ?string $model = LocationsOperator::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Locations';

    protected static ?string $navigationLabel = 'Operátori';

    protected static ?string $modelLabel = 'Operátora';

    protected static ?string $pluralModelLabel = 'Operátori';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Operátor')
                    ->required()
                    ->maxLength(100),

                TextInput::make('aml_api_key')
                    ->label('AML API key')
                    ->maxLength(250),

                Toggle::make('partner')
                    ->label('Partner')
                    ->default(false),

                Textarea::make('description')
                    ->label('Popis')
                    ->maxLength(250)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Operátor')
                    ->sortable()
                    ->searchable(),

                IconColumn::make('partner')
                    ->label('Partner')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('aml_api_key')
                    ->label('AML API key')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('description')
                    ->label('Popis')
                    ->limit(80)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocationsOperators::route('/'),
            'create' => CreateLocationsOperator::route('/create'),
            'edit' => EditLocationsOperator::route('/{record}/edit'),
        ];
    }
}
