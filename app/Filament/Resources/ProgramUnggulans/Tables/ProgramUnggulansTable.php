<?php

namespace App\Filament\Resources\ProgramUnggulans\Tables;

use App\Filament\Resources\ProgramUnggulans\ProgramUnggulanResource;
use App\Models\ProgramUnggulan;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProgramUnggulansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(false),
            ])
            ->content(view('filament.tables.program-unggulan-grid'))
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'libur' => 'Libur',
                        'nonaktif' => 'Nonaktif',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->recordUrl(fn (ProgramUnggulan $record) => ProgramUnggulanResource::getUrl('edit', ['record' => $record]));
    }
}
