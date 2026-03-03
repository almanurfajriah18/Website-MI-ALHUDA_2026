<?php

namespace App\Filament\Resources\SejarahSekolahs;

use App\Filament\Resources\SejarahSekolahs\Pages\CreateSejarahSekolah;
use App\Filament\Resources\SejarahSekolahs\Pages\EditSejarahSekolah;
use App\Filament\Resources\SejarahSekolahs\Pages\ListSejarahSekolahs;
use App\Filament\Resources\SejarahSekolahs\Schemas\SejarahSekolahForm;
use App\Filament\Resources\SejarahSekolahs\Tables\SejarahSekolahsTable;
use App\Models\SejarahSekolah;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class SejarahSekolahResource extends Resource
{
    protected static ?string $model = SejarahSekolah::class;

    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?string $navigationLabel = 'Sejarah Singkat';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClock;

    protected static ?string $modelLabel = 'Sejarah Sekolah';

    protected static ?string $pluralModelLabel = 'Sejarah Sekolah';

    public static function form(Schema $schema): Schema
    {
        return SejarahSekolahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SejarahSekolahsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListSejarahSekolahs::route('/'),
            'create' => CreateSejarahSekolah::route('/create'),
            'edit'   => EditSejarahSekolah::route('/{record}/edit'),
        ];
    }
}
