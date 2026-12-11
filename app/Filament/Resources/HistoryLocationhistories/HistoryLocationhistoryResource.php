<?php

namespace App\Filament\Resources\HistoryLocationhistories;

use App\Filament\Resources\HistoryLocationhistories\Pages\CreateHistoryLocationhistory;
use App\Filament\Resources\HistoryLocationhistories\Pages\EditHistoryLocationhistory;
use App\Filament\Resources\HistoryLocationhistories\Pages\ListHistoryLocationhistories;
use App\Models\HistoryLocationhistory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HistoryLocationhistoryResource extends Resource
{
    protected static ?string $model = HistoryLocationhistory::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Zmeny';

    protected static ?string $navigationLabel = 'Histórie prevádzky';

    protected static ?string $modelLabel = 'História prevádzky';

    protected static ?string $pluralModelLabel = 'Histórie prevádzky';

    protected static ?int $navigationSort = 1;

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

                Select::make('location_id')
                    ->label('Prevádzka')
                    ->relationship('locations_location', 'name')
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
                    ->required()
                    ->maxLength(100)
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

                TextColumn::make('locations_location.name')
                    ->label('Prevádzka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('users_user.username')
                    ->label('Používateľ')
                    ->sortable()
                    ->searchable(),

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
            'index' => ListHistoryLocationhistories::route('/'),
            'create' => CreateHistoryLocationhistory::route('/create'),
            'edit' => EditHistoryLocationhistory::route('/{record}/edit'),
        ];
    }
}