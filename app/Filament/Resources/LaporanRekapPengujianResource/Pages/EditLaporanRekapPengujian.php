<?php

namespace App\Filament\Resources\LaporanRekapPengujianResource\Pages;

use App\Filament\Resources\LaporanRekapPengujianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLaporanRekapPengujian extends EditRecord
{
    protected static string $resource = LaporanRekapPengujianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
