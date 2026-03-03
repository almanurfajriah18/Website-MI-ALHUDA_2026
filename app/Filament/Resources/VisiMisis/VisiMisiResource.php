<?php

namespace App\Filament\Resources\VisiMisis;

use App\Filament\Resources\VisiMisis\Pages\CreateVisiMisi;
use App\Filament\Resources\VisiMisis\Pages\EditVisiMisi;
use App\Filament\Resources\VisiMisis\Pages\ListVisiMisis;
use App\Filament\Resources\VisiMisis\Schemas\VisiMisiForm;
use App\Filament\Resources\VisiMisis\Tables\VisiMisisTable;
use App\Models\VisiMisi;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class VisiMisiResource extends Resource
{
    protected static ?string $model = VisiMisi::class;

    // ✅ PENTING: tipe HARUS sama
    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?string $navigationLabel = 'Visi & Misi';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedEye;

    public static function getModelLabel(): string
    {
        return 'Visi & Misi';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Visi & Misi';
    }

    public static function form(Schema $schema): Schema
    {
        return VisiMisiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VisiMisisTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListVisiMisis::route('/'),
            'create' => CreateVisiMisi::route('/create'),
            'edit'   => EditVisiMisi::route('/{record}/edit'),
        ];
    }
}
