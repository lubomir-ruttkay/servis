<?php

namespace App\Traits;

use App\Models\DjangoAdminLog;
use Illuminate\Database\Eloquent\Model;

trait LogsDjangoAdminAction
{
    public static function bootLogsDjangoAdminAction(): void
    {
        static::created(function (Model $model): void {
            if (! auth()->check()) {
                return;
            }

            DjangoAdminLog::recordAction(
                record: $model,
                actionFlag: DjangoAdminLog::ACTION_ADD,
                changeMessage: [['added' => []]],
            );
        });

        static::updated(function (Model $model): void {
            if (! auth()->check()) {
                return;
            }

            $changedFields = array_values(array_diff(
                array_keys($model->getChanges()),
                ['updated_at', 'modified'],
            ));

            DjangoAdminLog::recordAction(
                record: $model,
                actionFlag: DjangoAdminLog::ACTION_CHANGE,
                changeMessage: $changedFields !== [] ? [['changed' => ['fields' => $changedFields]]] : '',
            );
        });

        static::deleted(function (Model $model): void {
            if (! auth()->check()) {
                return;
            }

            DjangoAdminLog::recordAction(
                record: $model,
                actionFlag: DjangoAdminLog::ACTION_DELETE,
                changeMessage: '',
            );
        });
    }
}