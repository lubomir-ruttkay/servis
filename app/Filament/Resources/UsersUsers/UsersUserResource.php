<?php

namespace App\Filament\Resources\UsersUsers;

use App\Filament\Resources\UsersUsers\Pages\CreateUsersUser;
use App\Filament\Resources\UsersUsers\Pages\EditUsersUser;
use App\Filament\Resources\UsersUsers\Pages\ListUsersUsers;
use App\Filament\Resources\UsersUsers\Schemas\UsersUserForm;
use App\Filament\Resources\UsersUsers\Tables\UsersUsersTable;
use App\Models\UsersUser;
use App\Models\LocationsLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Placeholder;
use Illuminate\Database\Eloquent\Builder;

use App\Services\PasswordSecurityService;

use Filament\Schemas\Components\Utilities\Get;

class UsersUserResource extends Resource
{
    protected static ?string $model = UsersUser::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Používatelia';

    protected static ?string $modelLabel = 'Používateľa';

    protected static ?string $pluralModelLabel = 'Používatelia';

    protected static ?int $navigationSort = 2;    

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Základné údaje')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('username')
                            ->label('Používateľské meno')
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true),

                        /*TextInput::make('password')
                            ->label('Heslo')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state)),
*/
                        TextInput::make('new_password')
                            ->label('Nové heslo')
                            ->password()
                            ->revealable()
                            ->autocomplete('new-password')
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText(function (Get $get): string {
                                $isPrivileged = (bool) $get('is_superuser') || (bool) $get('is_staff');
                                $minLength = $isPrivileged
                                    ? (int) config('auth_security.password_policy.privileged_min_length', 20)
                                    : (int) config('auth_security.password_policy.min_length', 15);
                                $keepLimit = (int) config('auth_security.password_history.keep', 10);

                                return "Min. {$minLength} znakov, veľké/malé písmeno, číslica, špeciálny znak. Nesmie sa zhodovať s poslednými {$keepLimit} heslami. Nechajte prázdne, ak heslo nemeníte.";
                            }),

                        TextInput::make('first_name')
                            ->label('Meno')
                            ->maxLength(150),

                        TextInput::make('last_name')
                            ->label('Priezvisko')
                            ->maxLength(150),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(254),

                        TextInput::make('phone')
                            ->label('Telefón')
                            ->tel()
                            ->maxLength(20),
                    ]),
                ]),

            Section::make('Funkcie, práva a prevádzky')
                ->schema([
                    Grid::make(3)->schema([
                        Toggle::make('is_active')
                            ->label('Aktívny')
                            ->default(true),

                        Toggle::make('is_staff')
                            ->label('Admin'),

                        Toggle::make('is_superuser')
                            ->label('Superpoužívateľ'),

                        Toggle::make('is_leader')
                            ->label('Prevádzkár'),

                        Toggle::make('is_reporter')
                            ->label('Dozor'),

                        Toggle::make('is_service')
                            ->label('Servisný technik'),
                    ]),

                Select::make('locations')
                    ->label('Prevádzky')
                    ->relationship(
                        name: 'locations',
                        modifyQueryUsing: fn (Builder $query): Builder => $query->orderBy('name'),
                    )
                    ->getOptionLabelFromRecordUsing(function (LocationsLocation $record): string {
                        $address = collect([$record->city, $record->street])
                            ->map(fn (?string $part): string => trim((string) $part))
                            ->filter()
                            ->implode(', ');

                        return $address !== ''
                            ? "{$record->name} ({$address})"
                            : (string) $record->name;
                    })
                    ->getSearchResultsUsing(function (string $search): array {
                        $pattern = '%' . $search . '%';

                        return LocationsLocation::query()
                            ->where(function (Builder $query) use ($pattern): void {
                                $query->where('name', 'ilike', $pattern)
                                    ->orWhere('city', 'ilike', $pattern)
                                    ->orWhere('street', 'ilike', $pattern);
                            })
                            ->orderBy('name')
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(function (LocationsLocation $record): array {
                                $address = collect([$record->city, $record->street])
                                    ->map(fn (?string $part): string => trim((string) $part))
                                    ->filter()
                                    ->implode(', ');

                                $label = $address !== ''
                                    ? "{$record->name} ({$address})"
                                    : (string) $record->name;

                                return [$record->getKey() => $label];
                            })
                            ->all();
                    })
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
                ]),

                Section::make('Dôležité dátumy')
                    ->schema([
                        Grid::make(2)->schema([
                            Placeholder::make('date_joined_info')
                            ->label('Dátum registrácie')
                            ->content(fn (?UsersUser $record): string => $record?->date_joined?->format('d.m.Y H:i:s') ?? 'Nikdy'),                            
                            Placeholder::make('last_login_info')
                            ->label('Posledné prihlásenie')
                            ->content(fn (?UsersUser $record): string => $record?->last_login?->format('d.m.Y H:i:s') ?? 'Nikdy'),
                    ])
                ])->visible(fn (string $operation): bool => $operation === 'edit'), 
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('username')
                    ->label('Používateľské meno')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('first_name')
                    ->label('Meno')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('last_name')
                    ->label('Priezvisko')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Telefón')
                    ->searchable(),

                IconColumn::make('is_leader')
                    ->label('Prevádzkár')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_reporter')
                    ->label('Dozor')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_service')
                    ->label('Technik')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_staff')
                    ->label('Admin')
                    ->boolean()
                    ->sortable(),
                    
                IconColumn::make('is_superuser')
                    ->label('Superpoužívateľ')
                    ->boolean()
                    ->sortable(),                    
            ])
            ->defaultSort('last_name');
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
            'index' => ListUsersUsers::route('/'),
            'create' => CreateUsersUser::route('/create'),
            'edit' => EditUsersUser::route('/{record}/edit'),
        ];
    }
}
