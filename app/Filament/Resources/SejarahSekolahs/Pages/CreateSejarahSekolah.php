<?php

namespace App\Filament\Resources\SejarahSekolahs\Pages;

use App\Filament\Resources\SejarahSekolahs\SejarahSekolahResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSejarahSekolah extends CreateRecord
{
    protected static string $resource = SejarahSekolahResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return 'full';
    }
}
