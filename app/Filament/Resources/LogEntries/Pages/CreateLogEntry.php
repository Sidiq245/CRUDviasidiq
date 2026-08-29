<?php

namespace App\Filament\Resources\LogEntries\Pages;

use App\Filament\Resources\LogEntries\LogEntryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLogEntry extends CreateRecord
{
    protected static string $resource = LogEntryResource::class;
    protected static ?string $title = 'Add New Note';

//setelah create akan otomatis kembali ke halaman index//
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
