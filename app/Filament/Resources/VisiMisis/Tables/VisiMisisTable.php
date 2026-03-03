<?php

namespace App\Filament\Resources\VisiMisis\Tables;

use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;

class VisiMisisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                ViewColumn::make('content')
                    ->label('')
                    ->extraCellAttributes(['class' => 'p-0'])
                    ->view('filament.tables.columns.visi-misi-card'),
            ])
            ->filters([
                //
            ]);
    }
}
