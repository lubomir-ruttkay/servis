<?php

namespace App\Filament\Resources\UsersGroups;

use App\Filament\Resources\UsersGroups\Pages\CreateUsersGroup;
use App\Filament\Resources\UsersGroups\Pages\EditUsersGroup;
use App\Filament\Resources\UsersGroups\Pages\ListUsersGroups;
use App\Filament\Resources\UsersGroups\Schemas\UsersGroupForm;
use App\Filament\Resources\UsersGroups\Tables\UsersGroupsTable;
use App\Models\UsersGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

class UsersGroupResource extends Resource
{
    protected static ?string $model = UsersGroup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Skupiny';

    protected static ?string $modelLabel = 'Skupina';

    protected static ?string $pluralModelLabel = 'Skupiny';

    protected static ?int $navigationSort = 1;    

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
       // return UsersGroupForm::configure($schema);
        return $schema->components([
            TextInput::make('name')
                ->label('Názov skupiny')
                ->required()
                ->maxLength(50),

            TextInput::make('mail')
                ->label('Email')
                ->email()
                ->maxLength(100),

            Textarea::make('description')
                ->label('Popis skupiny')
                ->maxLength(250)
                ->columnSpanFull(),

            Select::make('users')
                ->label('Používatelia')
                ->relationship('users', 'username')
                ->multiple()
                ->preload()
                ->searchable()
                ->columnSpanFull(),
        ]);       
    }

    public static function table(Table $table): Table
    {
        //return UsersGroupsTable::configure($table);
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Názov skupiny')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Popis skupiny')
                    ->limit(80)
                    ->searchable(),

                TextColumn::make('mail')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('users_count')
                    ->label('Počet používateľov')
                    ->counts('users')
                    ->sortable(),
            ])
            ->defaultSort('name');        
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
            'index' => ListUsersGroups::route('/'),
            'create' => CreateUsersGroup::route('/create'),
            'edit' => EditUsersGroup::route('/{record}/edit'),
        ];
    }
}
