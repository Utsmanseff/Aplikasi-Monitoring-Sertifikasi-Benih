<?php

namespace App\Filament\Resources\KelasBenihResource\Pages;

use App\Filament\Resources\KelasBenihResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKelasBenihs extends ListRecords
{
    protected static string $resource = KelasBenihResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
