<?php

namespace App\Filament\Resources\LaporanHasilInspeksiResource\Pages;

use App\Filament\Resources\LaporanHasilInspeksiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanHasilInspeksi extends EditRecord
{
    protected static string $resource = LaporanHasilInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
