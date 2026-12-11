<?php

namespace App\Filament\Resources\RvoAmlchecks;

use App\Filament\Resources\RvoAmlchecks\Pages\CreateRvoAmlcheck;
use App\Filament\Resources\RvoAmlchecks\Pages\EditRvoAmlcheck;
use App\Filament\Resources\RvoAmlchecks\Pages\ListRvoAmlchecks;
use App\Models\RvoAmlcheck;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RvoAmlcheckResource extends Resource
{
    protected static ?string $model = RvoAmlcheck::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Rvo';

    protected static ?string $navigationLabel = 'Záznamy AML kontrol';

    protected static ?string $modelLabel = 'Záznam AML kontroly';

    protected static ?string $pluralModelLabel = 'Záznamy AML kontrol';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Kontext a výsledok')
                ->schema([
                    Grid::make(2)->schema([
                        DateTimePicker::make('created')
                            ->label('Vytvorené')
                            ->disabled(),

                        Select::make('user_id')
                            ->label('Používateľ')
                            ->relationship('users_user', 'username')
                            ->searchable()
                            ->preload(),

                        Select::make('location_id')
                            ->label('Prevádzka')
                            ->relationship('locations_location', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('ip')
                            ->label('IP')
                            ->maxLength(100),

                        TextInput::make('result')
                            ->label('Result')
                            ->maxLength(100),

                        TextInput::make('status_code')
                            ->label('Status kód')
                            ->maxLength(100),

                        TextInput::make('status')
                            ->label('Status')
                            ->maxLength(100)
                            ->columnSpanFull(),
                    ]),
                ]),

            Section::make('Údaje osoby')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('first_name')
                            ->label('Krstné meno')
                            ->maxLength(100),

                        TextInput::make('last_name')
                            ->label('Priezvisko')
                            ->maxLength(100),

                        TextInput::make('birth_number')
                            ->label('Rodné číslo')
                            ->maxLength(100),

                        DatePicker::make('birth_date')
                            ->label('Dátum narodenia'),

                        TextInput::make('id_number')
                            ->label('Číslo dokladu')
                            ->maxLength(13),

                        TextInput::make('id_country')
                            ->label('Kód krajiny')
                            ->maxLength(3),
                    ]),
                ]),

            Section::make('Dáta odpovede')
                ->schema([
                    Textarea::make('data')
                        ->label('Data')
                        ->rows(6)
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
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('users_user.username')
                    ->label('Používateľ')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('locations_location.name')
                    ->label('Prevádzka')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('first_name')
                    ->label('Krstné meno')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('last_name')
                    ->label('Priezvisko')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('result')
                    ->label('Result')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->sortable()
                    ->searchable(),                    
            ])
            ->filters([
                SelectFilter::make('user')
                    ->label('Používateľ')
                    ->relationship('users_user', 'username')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('result')
                    ->label('Result')
                    ->options(fn (): array => RvoAmlcheck::query()
                        ->whereNotNull('result')
                        ->where('result', '!=', '')
                        ->distinct()
                        ->orderBy('result')
                        ->pluck('result', 'result')
                        ->all()),

                SelectFilter::make('location')
                    ->label('Prevádzka')
                    ->relationship('locations_location', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('created', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRvoAmlchecks::route('/'),
            'create' => CreateRvoAmlcheck::route('/create'),
            'edit' => EditRvoAmlcheck::route('/{record}/edit'),
        ];
    }
}
