<?php

namespace App\Filament\Resources\LogEntries\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class LogEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\DatePicker::make('entry_date')
                    ->required()
                    ->label('Entry Date'),

                Forms\Components\Textarea::make('learning_outcomes')
                    ->required()
                    ->label('Learning Outcomes')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('activities_done')
                    ->required()
                    ->label('Activities Done')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('output_result')
                    ->required()
                    ->label('Output Result')
                    ->columnSpanFull(),

                // ★★★ UBAH INI: DARI TEXTAREA MENJADI SELECT (DROPDOWN) ★★★
                Forms\Components\Select::make('supervisor_notes')
                    ->label('Status')
                    ->options([
                        'selesai' => 'Selesai',
                        'belum_selesai' => 'Belum Selesai',
                        'revisi' => 'Revisi',
                    ])
                    ->required(),
            ]);
    }
}