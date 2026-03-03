<?php

namespace App\Filament\Resources\SepatahKatas\Pages;

use App\Filament\Resources\SepatahKatas\SepatahKataResource;
use Filament\Resources\Pages\EditRecord;

class EditSepatahKata extends EditRecord
{
    protected static string $resource = SepatahKataResource::class;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
