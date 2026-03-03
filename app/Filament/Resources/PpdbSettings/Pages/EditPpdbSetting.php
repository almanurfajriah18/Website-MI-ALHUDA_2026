<?php

namespace App\Filament\Resources\PpdbSettings\Pages;

use App\Filament\Resources\PpdbSettings\PpdbSettingResource;
use Filament\Resources\Pages\EditRecord;

class EditPpdbSetting extends EditRecord
{
    protected static string $resource = PpdbSettingResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $onlineOpen = (bool) ($data['online_open'] ?? true);
        $offlineOpen = (bool) ($data['offline_open'] ?? true);

        $data['closing_active'] = (! $onlineOpen) && (! $offlineOpen);

        return $data;
    }
}
