<?php

namespace App\Filament\Resources\SepatahKatas;

use App\Filament\Resources\SepatahKatas\Pages\CreateSepatahKata;
use App\Filament\Resources\SepatahKatas\Pages\EditSepatahKata;
use App\Filament\Resources\SepatahKatas\Pages\ListSepatahKatas;
use App\Filament\Resources\SepatahKatas\Schemas\SepatahKataForm;
use App\Filament\Resources\SepatahKatas\Tables\SepatahKatasTable;
use App\Models\SepatahKata;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class SepatahKataResource extends Resource
{
    protected static ?string $model = SepatahKata::class;

    protected static string|UnitEnum|null $navigationGroup = 'Profile Guru';

    protected static ?string $navigationLabel = 'Sepatah Kata';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $modelLabel = 'Sepatah Kata';

    protected static ?string $pluralModelLabel = 'Sepatah Kata';

    public static function form(Schema $schema): Schema
    {
        return SepatahKataForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SepatahKatasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSepatahKatas::route('/'),
            'create' => CreateSepatahKata::route('/create'),
            'edit' => EditSepatahKata::route('/{record}/edit'),
        ];
    }
}
