<?php

namespace App\Filament\Resources\PpdbSettings;

use App\Filament\Resources\PpdbSettings\Pages\CreatePpdbSetting;
use App\Filament\Resources\PpdbSettings\Pages\EditPpdbSetting;
use App\Filament\Resources\PpdbSettings\Pages\ListPpdbSettings;
use App\Models\PpdbSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use UnitEnum;

class PpdbSettingResource extends Resource
{
    protected static ?string $model = PpdbSetting::class;

    protected static string|UnitEnum|null $navigationGroup = 'PPDB';
    protected static ?string $navigationLabel = 'PPDB';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('01 · Upload Media Promosi (Brosur)')
                ->columnSpanFull()
                ->schema([
                    FileUpload::make('brochure')
                        ->label('Brosur / Poster PPDB')
                        ->disk('public')
                        ->directory('ppdb')
                        ->image()
                        ->imageEditor()
                        ->helperText('Format JPG/PNG. Disarankan rasio poster A4 atau 4:5.'),
                    TextInput::make('google_form_link')
                        ->label('Link Formulir Pendaftaran Online')
                        ->url()
                        ->placeholder('https://forms.gle/...')
                        ->helperText('Tautan ini dipakai pada tombol "Daftar Online" di frontend.'),
                ]),

            Section::make('02 · Persyaratan & Alur Pendaftaran')
                ->columnSpanFull()
                ->schema([
                    Section::make('Dokumen Wajib')
                        ->columns(2)
                        ->schema([
                            Textarea::make('requirements_online')
                                ->label('Online')
                                ->rows(6)
                                ->placeholder("1. Fotokopi Akta Kelahiran\n2. Fotokopi Kartu Keluarga\n3. ...")
                                ->helperText('Isi poin per baris untuk pendaftaran online.')
                                ->columnSpan(1),
                            Textarea::make('requirements_offline')
                                ->label('Offline')
                                ->rows(6)
                                ->placeholder("1. Fotokopi Akta Kelahiran\n2. Fotokopi Kartu Keluarga\n3. ...")
                                ->helperText('Isi poin per baris untuk pendaftaran offline.')
                                ->columnSpan(1),
                        ])
                        ->columnSpanFull(),

                    Section::make('Langkah Pendaftaran')
                        ->columns(2)
                        ->schema([
                            Textarea::make('steps_online')
                                ->label('Online')
                                ->rows(6)
                                ->placeholder("Langkah 1: ...\nLangkah 2: ...")
                                ->helperText('Gunakan format per baris.')
                                ->columnSpan(1),
                            Textarea::make('steps_offline')
                                ->label('Offline')
                                ->rows(6)
                                ->placeholder("Langkah 1: Datang ke sekolah\nLangkah 2: Serahkan berkas\nLangkah 3: ...")
                                ->helperText('Gunakan format per baris.')
                                ->columnSpan(1),
                        ])
                        ->columnSpanFull(),
                ]),

            Section::make('03 · Pesan Penutup Otomatis')
                ->columnSpanFull()
                ->schema([
                    Section::make('Status Pendaftaran Online')
                        ->columns(1)
                        ->schema([
                            Toggle::make('online_open')
                                ->label('Nonaktif/Aktif')
                                ->default(true)
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $offlineOpen = (bool) $get('offline_open');
                                    $allClosed = (! $state) && (! $offlineOpen);
                                    $set('closing_active', $allClosed);
                                    $set('all_open', ! $allClosed);
                                }),
                            TextInput::make('closing_title_online')
                                ->label('Judul Pengumuman')
                                ->placeholder('Pendaftaran Online Ditutup'),
                            Textarea::make('closing_message_online')
                                ->label('Pesan Detail')
                                ->rows(3)
                                ->placeholder('Mohon maaf, pendaftaran online sementara ditutup.'),
                        ])
                        ->columnSpanFull(),

                    Section::make('Status Pendaftaran Offline')
                        ->columns(1)
                        ->schema([
                            Toggle::make('offline_open')
                                ->label('Nonaktif/Aktif')
                                ->default(true)
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $onlineOpen = (bool) $get('online_open');
                                    $allClosed = (! $state) && (! $onlineOpen);
                                    $set('closing_active', $allClosed);
                                    $set('all_open', ! $allClosed);
                                }),
                            TextInput::make('closing_title_offline')
                                ->label('Judul Pengumuman')
                                ->placeholder('Pendaftaran Offline Ditutup'),
                            Textarea::make('closing_message_offline')
                                ->label('Pesan Detail')
                                ->rows(3)
                                ->placeholder('Mohon maaf, pendaftaran offline sementara ditutup.'),
                        ])
                        ->columnSpanFull(),

                    Section::make('Status Semua Pendaftaran')
                        ->columns(1)
                        ->schema([
                            Toggle::make('all_open')
                                ->label('Nonaktif/Aktif')
                                ->default(true)
                                ->live()
                                ->dehydrated(false)
                                ->afterStateHydrated(function (callable $set, callable $get) {
                                    $onlineOpen = (bool) $get('online_open');
                                    $offlineOpen = (bool) $get('offline_open');
                                    $legacyClosed = (bool) $get('closing_active');
                                    $allClosed = $legacyClosed || ((! $onlineOpen) && (! $offlineOpen));
                                    $set('all_open', ! $allClosed);
                                })
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $closingActive = ! $state;
                                    $set('closing_active', $closingActive);
                                    $set('online_open', $state);
                                    $set('offline_open', $state);
                                }),
                            TextInput::make('closing_title_both')
                                ->label('Judul Pengumuman')
                                ->placeholder('Pendaftaran PPDB Ditutup'),
                            Textarea::make('closing_message_both')
                                ->label('Pesan Detail')
                                ->rows(3)
                                ->placeholder('Mohon maaf, pendaftaran PPDB sementara ditutup.'),
                        ])
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime()
                    ->sortable(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPpdbSettings::route('/'),
            'create' => CreatePpdbSetting::route('/create'),
            'edit' => EditPpdbSetting::route('/{record}/edit'),
        ];
    }
}
