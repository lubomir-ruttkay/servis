<?php

namespace App\Filament\Widgets;

use App\Models\DjangoAdminLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentAdminActionsWidget extends BaseWidget
{
    protected static ?string $heading = 'Moje posledné admin akcie';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                return DjangoAdminLog::query()
                    ->where('user_id', auth()->id() ?? 0)
                    ->orderByDesc('action_time')
                    ->orderByDesc('id')
                    ->limit(10);
            })
            ->paginated(false)
            ->columns([
                TextColumn::make('action_time')
                    ->label('Čas akcie')
                    ->dateTime('d.m.Y H:i:s'),

                TextColumn::make('action_flag')
                    ->label('Akcia')
                    ->badge()
                    ->formatStateUsing(fn (int|string|null $state): string => match ((int) $state) {
                        DjangoAdminLog::ACTION_ADD => 'Pridanie',
                        DjangoAdminLog::ACTION_CHANGE => 'Úprava',
                        DjangoAdminLog::ACTION_DELETE => 'Zmazanie',
                        default => (string) $state,
                    })
                    ->color(fn (int|string|null $state): string => match ((int) $state) {
                        DjangoAdminLog::ACTION_ADD => 'success',
                        DjangoAdminLog::ACTION_CHANGE => 'warning',
                        DjangoAdminLog::ACTION_DELETE => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('object_repr')
                    ->label('Záznam')
                    ->limit(80),

                TextColumn::make('object_id')
                    ->label('ID'),

                TextColumn::make('change_message')
                    ->label('Detail zmeny')
                    ->limit(100)
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}