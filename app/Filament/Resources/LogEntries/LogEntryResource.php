<?php

namespace App\Filament\Resources\LogEntries;

use App\Filament\Resources\LogEntries\Pages\CreateLogEntry;
use App\Filament\Resources\LogEntries\Pages\EditLogEntry;
use App\Filament\Resources\LogEntries\Pages\ListLogEntries;
use App\Filament\Resources\LogEntries\Schemas\LogEntryForm;
use App\Filament\Resources\LogEntries\Tables\LogEntriesTable;
use App\Models\LogEntry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LogEntryResource extends Resource
{
    protected static ?string $model = LogEntry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'entry_date';

    // ★★★ MULTI-USER LOGIC (BISA LIHAT SEMUA ATAU MILIK SENDIRI) ★★★
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Jika user yang login BUKAN admin, hanya lihat data miliknya sendiri
        if (Auth::check() && Auth::user()->email !== 'admin@gmail.com') {
            $query->where('user_id', Auth::id());
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return LogEntryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LogEntriesTable::configure($table);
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
            'index' => ListLogEntries::route('/'),
            'create' => CreateLogEntry::route('/create'),
            'edit' => EditLogEntry::route('/{record}/edit'),
        ];
    }
}