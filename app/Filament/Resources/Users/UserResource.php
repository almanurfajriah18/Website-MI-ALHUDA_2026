<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;
use BackedEnum;

class UserResource extends Resource
{
    // 🔹 Model yang digunakan
    protected static ?string $model = User::class;

    // 🔹 GROUP SIDEBAR
    protected static string|UnitEnum|null $navigationGroup = 'Default';

    // 🔹 NAMA MENU
    protected static ?string $navigationLabel = 'User';

    protected static ?string $modelLabel = 'User';

    protected static ?string $pluralModelLabel = 'User';

    // 🔹 ICON MENU
    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedUser;

    // 🔹 Form
    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    // 🔹 Table
    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    // 🔹 Relations
    public static function getRelations(): array
    {
        return [];
    }

    // 🔹 Pages
    public static function getPages(): array
    {
        return [
            'index'  => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit'   => EditUser::route('/{record}/edit'),
        ];
    }

    // 🔹 Agar bisa edit user soft deleted
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
