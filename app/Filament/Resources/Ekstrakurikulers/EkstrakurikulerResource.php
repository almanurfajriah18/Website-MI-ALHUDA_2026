<?php

namespace App\Filament\Resources\Ekstrakurikulers;

use App\Filament\Resources\Ekstrakurikulers\Pages;
use App\Models\Ekstrakurikuler;

use BackedEnum;
use UnitEnum;

use Filament\Resources\Resource;

use Filament\Schemas\Schema;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Hidden;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

use Illuminate\Support\Str;

class EkstrakurikulerResource extends Resource
{
    protected static ?string $model = Ekstrakurikuler::class;

    // Filament 4 strict typing
    protected static string|UnitEnum|null $navigationGroup = 'Kegiatan';
    protected static ?string $navigationLabel = 'Ekstrakurikuler';

    // Safe: use heroicon string (avoids enum error)
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function getModelLabel(): string
    {
        return 'Ekstrakurikuler';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Ekstrakurikuler';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Ekstrakurikuler')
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
                        ->default(fn (?Ekstrakurikuler $record) => $record?->days ?? ($record?->day ? [$record->day] : []))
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
                        ->directory('ekstrakurikuler')
                        ->image()
                        ->required()
                        ->imagePreviewHeight(120)
                        ->columnSpanFull(),

                    FileUpload::make('images')
                        ->label('Galeri Foto')
                        ->disk('public')
                        ->directory('ekstrakurikuler')
                        ->image()
                        ->multiple()
                        ->imagePreviewHeight(120)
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
            ])
            ->content(view('filament.tables.ekstrakurikuler-grid'))
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'libur' => 'Libur',
                        'nonaktif' => 'Nonaktif',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->recordUrl(fn (Ekstrakurikuler $record) => static::getUrl('edit', ['record' => $record]));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEkstrakurikulers::route('/'),
            'create' => Pages\CreateEkstrakurikuler::route('/create'),
            'edit' => Pages\EditEkstrakurikuler::route('/{record}/edit'),
        ];
    }
}
