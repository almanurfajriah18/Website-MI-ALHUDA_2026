<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Berita')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(12)
                            ->extraAttributes(['class' => 'w-full max-w-full'])
                            ->schema([
                                Section::make('Konten Berita')
                                    ->columnSpan(8)
                                    ->schema([
                                    TextInput::make('title')
                                        ->label('Judul Berita')
                                        ->required()
                                        ->maxLength(180)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            $set('slug', Str::slug((string) $state));
                                        }),

                                Hidden::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                RichEditor::make('content')
                                    ->label('Konten Berita')
                                    ->required(),

                                Textarea::make('excerpt')
                                    ->label('Ringkasan (Excerpt)')
                                    ->rows(3),
                            ]),

                                Section::make('Publikasi')
                                    ->columnSpan(4)
                                    ->schema([
                                    Select::make('status')
                                        ->label('Status')
                                        ->options([
                                            'draft' => 'Draft',
                                            'published' => 'Publikasi',
                                        ])
                                        ->default('draft')
                                        ->required(),

                                DatePicker::make('published_at')
                                    ->label('Tanggal')
                                    ->placeholder('Pilih tanggal'),
                            ]),

                                Section::make('Gambar Unggulan')
                                    ->columnSpan(4)
                                    ->schema([
                                        FileUpload::make('image')
                                            ->label('Gambar Unggulan')
                                            ->disk('public')
                                        ->directory('berita')
                                        ->image()
                                        ->imageEditor()
                                        ->helperText('Disarankan: 1200x600px, Max 2MB'),
                            ]),
                                Section::make('Galeri Foto')
                                    ->columnSpan(4)
                                    ->schema([
                                        FileUpload::make('images')
                                            ->label('Foto Tambahan')
                                            ->disk('public')
                                        ->directory('berita')
                                        ->image()
                                        ->multiple()
                                        ->reorderable()
                                        ->appendFiles()
                                        ->helperText('Bisa tambah banyak foto untuk ditampilkan di frontend.'),
                            ]),
                                Section::make('Kategori')
                                    ->columnSpan(4)
                                    ->schema([
                                        Select::make('category')
                                            ->label('Kategori')
                                            ->options([
                                                'utama' => 'Berita Utama',
                                                'sekolah' => 'Informasi Sekolah',
                                                'agenda' => 'Agenda Kegiatan',
                                                'prestasi' => 'Prestasi Siswa',
                                            ]),
                                    ]),
                        ]),
                    ]),
            ]);
    }
}
