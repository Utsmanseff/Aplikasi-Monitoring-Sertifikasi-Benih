<?php

namespace App\Filament\Resources\StatusPemohonResource\Pages;

use App\Filament\Resources\StatusPemohonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusPemohon extends EditRecord
{
    protected static string $resource = StatusPemohonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
