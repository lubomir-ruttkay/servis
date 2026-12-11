<?php

namespace App\Filament\Resources\HistoryServicehistories;

use App\Filament\Resources\HistoryServicehistories\Pages\CreateHistoryServicehistory;
use App\Filament\Resources\HistoryServicehistories\Pages\EditHistoryServicehistory;
use App\Filament\Resources\HistoryServicehistories\Pages\ListHistoryServicehistories;
use App\Models\HistoryServicehistory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HistoryServicehistoryResource extends Resource
{
    protected static ?string $model = HistoryServicehistory::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Zmeny';

    protected static ?string $navigationLabel = 'Histórie servisu';

    protected static ?string $modelLabel = 'História servisu';

    protected static ?string $pluralModelLabel = 'Histórie servisu';

    protected static ?int $navigationSort = 2;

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

                TextColumn::make('services_service.id')
                    ->label('Servis #')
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
            ->defaultSort('created', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHistoryServicehistories::route('/'),
            'create' => CreateHistoryServicehistory::route('/create'),
            'edit' => EditHistoryServicehistory::route('/{record}/edit'),
        ];
    }
}