<?php

namespace App\Filament\Resources\RvoAmlsettings;

use App\Filament\Resources\RvoAmlsettings\Pages\CreateRvoAmlsetting;
use App\Filament\Resources\RvoAmlsettings\Pages\EditRvoAmlsetting;
use App\Filament\Resources\RvoAmlsettings\Pages\ListRvoAmlsettings;
use App\Models\RvoAmlsetting;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RvoAmlsettingResource extends Resource
{
    protected static ?string $model = RvoAmlsetting::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Rvo';

    protected static ?string $navigationLabel = 'AML Nastavenia';

    protected static ?string $modelLabel = 'AML nastavenie';

    protected static ?string $pluralModelLabel = 'AML nastavenia';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('url')
                    ->label('URL')
                    ->required()
                    ->maxLength(200)
                    ->columnSpanFull(),

                TextInput::make('api_user')
                    ->label('apiUser')
                    ->required()
                    ->maxLength(30),

                TextInput::make('api_user_affiliate')
                    ->label('apiUserAffiliate')
                    ->required()
                    ->maxLength(30),

                TextInput::make('api_key')
                    ->label('apiKey')
                    ->password()
                    ->revealable()
                    ->maxLength(100),

                Toggle::make('default')
                    ->label('Default')
                    ->default(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('url')
                    ->label('URL')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('api_user')
                    ->label('apiUser')
                    ->sortable()
                    ->searchable(),

                IconColumn::make('default')
                    ->label('Default')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('api_user_affiliate')
                    ->label('apiUserAffiliate')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created')
                    ->label('Vytvorené')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRvoAmlsettings::route('/'),
            'create' => CreateRvoAmlsetting::route('/create'),
            'edit' => EditRvoAmlsetting::route('/{record}/edit'),
        ];
    }

    protected function afterCreate(): void
    {
        if (! RvoAmlsetting::query()->where('default', true)->exists()) {
            $this->record->update(['default' => true]);
            return;
        }

        if ($this->record->default) {
            RvoAmlsetting::query()
                ->whereKeyNot($this->record->getKey())
                ->where('default', true)
                ->update(['default' => false]);
        }
    }    
}
