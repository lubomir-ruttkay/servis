<?php

namespace App\Filament\Resources\MonitoringMonitoringrecords\Pages;

use App\Filament\Resources\MonitoringMonitoringrecords\MonitoringMonitoringrecordResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonitoringMonitoringrecord extends EditRecord
{
    protected static string $resource = MonitoringMonitoringrecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
