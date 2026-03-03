<?php

namespace App\Filament\Resources\ProgramUnggulans\Schemas;

use App\Models\ProgramUnggulan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;

class ProgramUnggulanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Program Unggulan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug((string) $state));
                            }),

                        Hidden::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'libur' => 'Libur',
                                'nonaktif' => 'Nonaktif',
                            ])
                            ->required()
                            ->default('aktif'),

                        Select::make('days')
                            ->label('Jadwal')
                            ->multiple()
                            ->default(fn (?ProgramUnggulan $record) => $record?->days ?? [])
                            ->options([
                                'senin' => 'Senin',
                                'selasa' => 'Selasa',
                                'rabu' => 'Rabu',
                                'kamis' => 'Kamis',
                                'jumat' => 'Jumat',
                                'sabtu' => 'Sabtu',
                                'minggu' => 'Minggu',
                            ]),

                        TextInput::make('instagram_link')
                            ->label('Instagram')
                            ->placeholder('https://instagram.com/...')
                            ->url()
                            ->maxLength(255),

                        FileUpload::make('image')
                            ->label('Gambar')
                            ->disk('public')
                            ->directory('program-unggulan')
                            ->image()
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('images')
                            ->label('Galeri Foto')
                            ->disk('public')
                            ->directory('program-unggulan')
                            ->image()
                            ->multiple()
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label('Deskripsi')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull()
                            ->extraAttributes([
                                'style' => 'min-height: 240px;',
                            ])
                            ->extraInputAttributes([
                                'style' => 'min-height: 240px; font-size: 16px;',
                            ]),
                    ]),
            ]);
    }
}
