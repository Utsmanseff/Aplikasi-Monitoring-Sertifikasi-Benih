<?php

namespace App\Filament\Resources\PengujianBenihResource\Pages;

use App\Filament\Resources\PengujianBenihResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPengujianBenihs extends ListRecords
{
    protected static string $resource = PengujianBenihResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
