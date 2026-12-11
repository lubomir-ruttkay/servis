<?php

namespace App\Filament\Resources\RvoRvodbinfos;

use App\Filament\Resources\RvoRvodbinfos\Pages\CreateRvoRvodbinfo;
use App\Filament\Resources\RvoRvodbinfos\Pages\EditRvoRvodbinfo;
use App\Filament\Resources\RvoRvodbinfos\Pages\ListRvoRvodbinfos;
use App\Models\RvoRvodbinfo;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RvoRvodbinfoResource extends Resource
{
    protected static ?string $model = RvoRvodbinfo::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Rvo';

    protected static ?string $navigationLabel = 'RVO db info';

    protected static ?string $modelLabel = 'RVO db info';

    protected static ?string $pluralModelLabel = 'RVO db info';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('seq_number')
                    ->label('Sekvenčné číslo')
                    ->numeric()
                    ->default(0)
                    ->required(),

                DateTimePicker::make('modified')
                    ->label('Zmenené')
                    ->disabled(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('seq_number')
                    ->label('Sekvenčné číslo')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('modified')
                    ->label('Zmenené')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('modified', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRvoRvodbinfos::route('/'),
            'create' => CreateRvoRvodbinfo::route('/create'),
            'edit' => EditRvoRvodbinfo::route('/{record}/edit'),
        ];
    }
}
