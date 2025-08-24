<?php

namespace App\Filament\Resources\LaporanRekapPermohonanResource\Pages;

use App\Filament\Resources\LaporanRekapPermohonanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanRekapPermohonan extends EditRecord
{
    protected static string $resource = LaporanRekapPermohonanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
