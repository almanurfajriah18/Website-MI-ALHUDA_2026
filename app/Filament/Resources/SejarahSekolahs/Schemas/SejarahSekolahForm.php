<?php

namespace App\Filament\Resources\SejarahSekolahs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class SejarahSekolahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sejarah Singkat')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Halaman')
                            ->required()
                            ->maxLength(160),

                        FileUpload::make('image')
                            ->label('Gambar Utama')
                            ->disk('public')
                            ->directory('sejarah-sekolah')
                            ->image()
                            ->imageEditor()
                            ->helperText('Disarankan: 1200x600px, Max 2MB'),

                        FileUpload::make('images')
                            ->label('Galeri Foto')
                            ->disk('public')
                            ->directory('sejarah-sekolah')
                            ->image()
                            ->multiple()
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label('Konten Sejarah')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
