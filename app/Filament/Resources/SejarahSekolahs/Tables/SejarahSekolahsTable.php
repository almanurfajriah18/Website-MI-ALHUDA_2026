<?php

namespace App\Filament\Resources\SejarahSekolahs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SejarahSekolahsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(80),

                TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
    }
}
