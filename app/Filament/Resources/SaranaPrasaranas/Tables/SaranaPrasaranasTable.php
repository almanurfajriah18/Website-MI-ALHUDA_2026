<?php

namespace App\Filament\Resources\SaranaPrasaranas\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SaranaPrasaranasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('short_description')
                    ->label('Deskripsi Singkat')
                    ->limit(80),
                TextColumn::make('description')
                    ->label('Deskripsi Lengkap')
                    ->limit(80),
            ])
            ->content(view('filament.tables.sarana-prasarana-grid'))
            ->filters([
                //
            ]);
    }
}
