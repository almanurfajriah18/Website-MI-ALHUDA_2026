<?php

namespace App\Filament\Resources\Beritas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BeritasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(60),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'utama' => 'Berita Utama',
                        'sekolah' => 'Informasi Sekolah',
                        'agenda' => 'Agenda Kegiatan',
                        'prestasi' => 'Prestasi Siswa',
                        default => $state ?? '-',
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('published_at')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Publikasi',
                    ]),
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'utama' => 'Berita Utama',
                        'sekolah' => 'Informasi Sekolah',
                        'agenda' => 'Agenda Kegiatan',
                        'prestasi' => 'Prestasi Siswa',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
