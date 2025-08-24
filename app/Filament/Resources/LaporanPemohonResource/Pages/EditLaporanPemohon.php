<?php

namespace App\Filament\Resources\LaporanPemohonResource\Pages;

use App\Filament\Resources\LaporanPemohonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanPemohon extends EditRecord
{
    protected static string $resource = LaporanPemohonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
