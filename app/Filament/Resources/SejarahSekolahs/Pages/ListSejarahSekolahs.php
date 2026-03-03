<?php

namespace App\Filament\Resources\SejarahSekolahs\Pages;

use App\Filament\Resources\SejarahSekolahs\SejarahSekolahResource;
use App\Models\SejarahSekolah;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSejarahSekolahs extends ListRecords
{
    protected static string $resource = SejarahSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Sejarah Sekolah')
                ->visible(fn (): bool => ! SejarahSekolah::query()->exists()),
        ];
    }
}
