<?php

namespace App\Filament\Resources\LaporanHasilPengujianResource\Pages;

use App\Filament\Resources\LaporanHasilPengujianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanHasilPengujian extends EditRecord
{
    protected static string $resource = LaporanHasilPengujianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
