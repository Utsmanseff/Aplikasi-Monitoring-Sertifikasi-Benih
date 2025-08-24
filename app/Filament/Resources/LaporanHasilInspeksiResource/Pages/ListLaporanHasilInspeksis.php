<?php

namespace App\Filament\Resources\LaporanHasilInspeksiResource\Pages;

use App\Filament\Resources\LaporanHasilInspeksiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanHasilInspeksis extends ListRecords
{
    protected static string $resource = LaporanHasilInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
