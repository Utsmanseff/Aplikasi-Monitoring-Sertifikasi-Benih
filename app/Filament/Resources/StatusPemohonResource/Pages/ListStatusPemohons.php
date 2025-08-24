<?php

namespace App\Filament\Resources\StatusPemohonResource\Pages;

use App\Filament\Resources\StatusPemohonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatusPemohons extends ListRecords
{
    protected static string $resource = StatusPemohonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
