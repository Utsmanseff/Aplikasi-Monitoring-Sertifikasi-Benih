<?php

namespace App\Filament\Resources\PermohonanSertifikasiResource\Pages;

use App\Filament\Resources\PermohonanSertifikasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPermohonanSertifikasis extends ListRecords
{
    protected static string $resource = PermohonanSertifikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
