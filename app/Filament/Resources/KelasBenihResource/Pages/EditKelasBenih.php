<?php

namespace App\Filament\Resources\KelasBenihResource\Pages;

use App\Filament\Resources\KelasBenihResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKelasBenih extends EditRecord
{
    protected static string $resource = KelasBenihResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
