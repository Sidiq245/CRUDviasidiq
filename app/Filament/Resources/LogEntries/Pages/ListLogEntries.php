<?php

namespace App\Filament\Resources\LogEntries\Pages;

use App\Filament\Resources\LogEntries\LogEntryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLogEntries extends ListRecords
{
    protected static string $resource = LogEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
