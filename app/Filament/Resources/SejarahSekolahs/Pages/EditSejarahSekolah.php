<?php

namespace App\Filament\Resources\SejarahSekolahs\Pages;

use App\Filament\Resources\SejarahSekolahs\SejarahSekolahResource;
use Filament\Resources\Pages\EditRecord;

class EditSejarahSekolah extends EditRecord
{
    protected static string $resource = SejarahSekolahResource::class;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return 'full';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
