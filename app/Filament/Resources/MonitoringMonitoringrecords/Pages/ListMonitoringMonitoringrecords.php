<?php

namespace App\Filament\Resources\MonitoringMonitoringrecords\Pages;

use App\Filament\Resources\MonitoringMonitoringrecords\MonitoringMonitoringrecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonitoringMonitoringrecords extends ListRecords
{
    protected static string $resource = MonitoringMonitoringrecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
