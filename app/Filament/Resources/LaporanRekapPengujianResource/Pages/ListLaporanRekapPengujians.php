<?php

namespace App\Filament\Resources\LaporanRekapPengujianResource\Pages;

use App\Filament\Resources\LaporanRekapPengujianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLaporanRekapPengujians extends ListRecords
{
    protected static string $resource = LaporanRekapPengujianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
