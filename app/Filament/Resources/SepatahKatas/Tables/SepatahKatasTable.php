<?php

namespace App\Filament\Resources\SepatahKatas\Tables;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Resources\SepatahKatas\SepatahKataResource;

class SepatahKatasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(asset('img/logo.png')),
                TextColumn::make('nama')
                    ->label('Nama'),
                TextColumn::make('jabatan')
                    ->label('Jabatan'),
                TextColumn::make('isi')
                    ->label('Isi Sambutan')
                    ->html()
                    ->wrap(),
            ])
            ->filters([
                //
            ]);
    }
}
