<?php

namespace App\Filament\Resources\LaporanRekapPermohonanResource\Pages;

use App\Filament\Resources\LaporanRekapPermohonanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanRekapPermohonans extends ListRecords
{
    protected static string $resource = LaporanRekapPermohonanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
