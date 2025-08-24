<?php

namespace App\Filament\Resources\LaporanMonitoringSertifikasiResource\Pages;

use App\Filament\Resources\LaporanMonitoringSertifikasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanMonitoringSertifikasi extends EditRecord
{
    protected static string $resource = LaporanMonitoringSertifikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
