<?php

namespace App\Filament\Resources\LogEntries\Pages;

use App\Filament\Resources\LogEntries\LogEntryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLogEntry extends EditRecord
{
    protected static string $resource = LogEntryResource::class;
    protected static ?string $title = 'Edit note';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    // ★★★ TAMBAHKAN FUNGSI INI AGAR LANGSUNG BALIK KE TABEL ★★★
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
