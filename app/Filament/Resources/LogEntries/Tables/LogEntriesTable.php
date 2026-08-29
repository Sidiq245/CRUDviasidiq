<?php

namespace App\Filament\Resources\LogEntries\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class LogEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_date')
                    ->date('d M Y')
                    ->sortable()
                    ->label('Date'),

                Tables\Columns\TextColumn::make('learning_outcomes')
                    ->wrap() // ★ Semua teks terlihat ke bawah
                    ->label('Learning Outcomes'),

                Tables\Columns\TextColumn::make('activities_done')
                    ->wrap() // ★ Semua teks terlihat ke bawah
                    ->label('Activities Done'),

                Tables\Columns\TextColumn::make('output_result')
                    ->wrap() // ★ Semua teks terlihat ke bawah
                    ->label('Output Result'),

                // Kolom Status dengan Badge Cantik
                Tables\Columns\TextColumn::make('supervisor_notes')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'belum_selesai' => 'warning',
                        'revisi' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'selesai' => 'Selesai',
                        'belum_selesai' => 'Belum Selesai',
                        'revisi' => 'Revisi',
                        default => $state,
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                Action::make('download')
                    ->label('📥 Download PDF')
                    ->color('danger')
                    ->url('/export-pdf'),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}