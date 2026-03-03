<?php

namespace App\Filament\Resources\DataGurus\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class DataGuruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Data Guru')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('foto')
                        ->label('Foto')
                        ->required()
                        ->image()
                        ->disk('public')
                        ->directory('guru')
                        ->imagePreviewHeight(120)
                        ->columnSpanFull(),

                    TextInput::make('nama')
                        ->label('Nama')
                        ->required(),

                    TextInput::make('nip')
                        ->label('NIP')
                        ->nullable()
                        ->dehydrateStateUsing(function (?string $state): ?string {
                            $value = trim((string) $state);

                            if ($value === '' || $value === '-') {
                                return null;
                            }

                            return $value;
                        })
                        ->unique(ignoreRecord: true)
                        ->placeholder('Boleh dikosongkan.'),

                    TextInput::make('jabatan')
                        ->label('Jabatan')
                        ->required(),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->placeholder('nama@example.com'),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'aktif' => 'Aktif',
                            'cuti' => 'Cuti',
                        ])
                        ->required(),
                ]),
        ]);
    }
}
