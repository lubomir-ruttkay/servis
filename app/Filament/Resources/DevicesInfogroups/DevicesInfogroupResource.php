<?php

namespace App\Filament\Resources\DevicesInfogroups;

use App\Filament\Resources\DevicesInfogroups\Pages\CreateDevicesInfogroup;
use App\Filament\Resources\DevicesInfogroups\Pages\EditDevicesInfogroup;
use App\Filament\Resources\DevicesInfogroups\Pages\ListDevicesInfogroups;
use App\Models\DevicesInfogroup;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DevicesInfogroupResource extends Resource
{
    protected static ?string $model = DevicesInfogroup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Devices';

    protected static ?string $navigationLabel = 'Skupiny pre informácie';

    protected static ?string $modelLabel = 'Skupinu pre informácie';

    protected static ?string $pluralModelLabel = 'Skupiny pre informácie';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Názov')
                    ->required()
                    ->maxLength(100),

                TextInput::make('mail')
                    ->label('Email')
                    ->email()
                    ->maxLength(100),

                TextInput::make('phone')
                    ->label('Telefón')
                    ->tel()
                    ->maxLength(100),
            ]),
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

                TextColumn::make('mail')
                    ->label('Email')
                    ->sortable()
                    ->searchable()
                    ->copyable(),

                TextColumn::make('phone')
                    ->label('Telefón')
                    ->sortable()
                    ->searchable()
                    ->copyable(),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDevicesInfogroups::route('/'),
            'create' => CreateDevicesInfogroup::route('/create'),
            'edit' => EditDevicesInfogroup::route('/{record}/edit'),
        ];
    }
}
