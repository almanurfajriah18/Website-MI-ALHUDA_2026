<?php

namespace App\Filament\Resources\SaranaPrasaranas;

use App\Filament\Resources\SaranaPrasaranas\Pages\CreateSaranaPrasarana;
use App\Filament\Resources\SaranaPrasaranas\Pages\EditSaranaPrasarana;
use App\Filament\Resources\SaranaPrasaranas\Pages\ListSaranaPrasaranas;
use App\Filament\Resources\SaranaPrasaranas\Schemas\SaranaPrasaranaForm;
use App\Filament\Resources\SaranaPrasaranas\Tables\SaranaPrasaranasTable;
use App\Models\SaranaPrasarana;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class SaranaPrasaranaResource extends Resource
{
    protected static ?string $model = SaranaPrasarana::class;

    // ✅ WAJIB sama dengan resource lain
    protected static string|UnitEnum|null $navigationGroup = 'Profil Sekolah';

    protected static ?string $navigationLabel = 'Sarana & Prasarana';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedBuildingOffice2;

    protected static ?string $modelLabel = 'Sarana Prasarana';

    protected static ?string $pluralModelLabel = 'Sarana Prasarana';

    public static function form(Schema $schema): Schema
    {
        return SaranaPrasaranaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaranaPrasaranasTable::configure($table)
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->recordUrl(fn (SaranaPrasarana $record) => static::getUrl('edit', ['record' => $record]));
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListSaranaPrasaranas::route('/'),
            'create' => CreateSaranaPrasarana::route('/create'),
            'edit'   => EditSaranaPrasarana::route('/{record}/edit'),
        ];
    }
}
