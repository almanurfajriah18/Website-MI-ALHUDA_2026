<?php

namespace App\Filament\Resources\ProgramUnggulans;

use App\Filament\Resources\ProgramUnggulans\Pages\CreateProgramUnggulan;
use App\Filament\Resources\ProgramUnggulans\Pages\EditProgramUnggulan;
use App\Filament\Resources\ProgramUnggulans\Pages\ListProgramUnggulans;
use App\Filament\Resources\ProgramUnggulans\Schemas\ProgramUnggulanForm;
use App\Filament\Resources\ProgramUnggulans\Tables\ProgramUnggulansTable;
use App\Models\ProgramUnggulan;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class ProgramUnggulanResource extends Resource
{
    protected static ?string $model = ProgramUnggulan::class;

    // 🔹 GROUP SIDEBAR
    protected static string|UnitEnum|null $navigationGroup = 'Kegiatan';

    // 🔹 NAMA MENU
    protected static ?string $navigationLabel = 'Program Unggulan';

    // 🔹 ICON
    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRocketLaunch;

    public static function getModelLabel(): string
    {
        return 'Program Unggulan';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Program Unggulan';
    }

    public static function form(Schema $schema): Schema
    {
        return ProgramUnggulanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramUnggulansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListProgramUnggulans::route('/'),
            'create' => CreateProgramUnggulan::route('/create'),
            'edit'   => EditProgramUnggulan::route('/{record}/edit'),
        ];
    }
}
