<?php

namespace App\Filament\Resources\LaporanRekapInspeksiResource\Pages;

use App\Filament\Resources\LaporanRekapInspeksiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanRekapInspeksi extends EditRecord
{
    protected static string $resource = LaporanRekapInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
