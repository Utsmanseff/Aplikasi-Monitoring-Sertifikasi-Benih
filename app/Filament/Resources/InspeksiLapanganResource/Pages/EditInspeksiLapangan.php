<?php

namespace App\Filament\Resources\InspeksiLapanganResource\Pages;

use App\Filament\Resources\InspeksiLapanganResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInspeksiLapangan extends EditRecord
{
    protected static string $resource = InspeksiLapanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
