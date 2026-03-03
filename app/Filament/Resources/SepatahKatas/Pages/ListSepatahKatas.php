<?php

namespace App\Filament\Resources\SepatahKatas\Pages;

use App\Filament\Resources\SepatahKatas\SepatahKataResource;
use App\Models\SepatahKata;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSepatahKatas extends ListRecords
{
    protected static string $resource = SepatahKataResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Sepatah Kata')
                ->visible(fn (): bool => ! SepatahKata::query()->exists()),
        ];
    }
}
