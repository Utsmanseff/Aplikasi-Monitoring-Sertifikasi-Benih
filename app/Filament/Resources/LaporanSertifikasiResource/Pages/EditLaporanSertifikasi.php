<?php

namespace App\Filament\Resources\LaporanSertifikasiResource\Pages;

use App\Filament\Resources\LaporanSertifikasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanSertifikasi extends EditRecord
{
    protected static string $resource = LaporanSertifikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
