<?php

namespace App\Filament\Resources\VisiMisis\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class VisiMisiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Visi & Misi')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('visi')
                            ->label('Visi')
                            ->required()
                            ->rows(4),

                        Textarea::make('misi')
                            ->label('Misi')
                            ->required()
                            ->rows(6),
                    ]),
            ]);
    }
}
