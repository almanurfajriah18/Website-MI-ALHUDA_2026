<?php

namespace App\Filament\Resources\SepatahKatas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class SepatahKataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kata Sambutan')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Foto')
                            ->disk('public')
                            ->directory('sepatah-kata')
                            ->image()
                            ->imageCropAspectRatio('1:1')
                            ->imagePreviewHeight(120)
                            ->circleCropper(),

                        TextInput::make('nama')
                            ->label('Nama')
                            ->required(),

                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required(),

                        RichEditor::make('isi')
                            ->label('Isi Kata Sambutan')
                            ->required(),
                    ]),
            ]);
    }
}
