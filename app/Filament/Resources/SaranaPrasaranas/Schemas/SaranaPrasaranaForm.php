<?php

namespace App\Filament\Resources\SaranaPrasaranas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SaranaPrasaranaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Sarana & Prasarana')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required(),
                        Textarea::make('short_description')
                            ->label('Deskripsi Singkat')
                            ->rows(2)
                            ->required(),
                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->rows(5)
                            ->required(),
                        FileUpload::make('image')
                            ->label('Gambar')
                            ->disk('public')
                            ->directory('sarana-prasarana')
                            ->image()
                            ->imagePreviewHeight('180')
                            ->required(),
                        FileUpload::make('images')
                            ->label('Galeri Foto')
                            ->disk('public')
                            ->directory('sarana-prasarana')
                            ->image()
                            ->multiple()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
