<?php

namespace App\Filament\Resources\PengujianBenihResource\Pages;

use App\Filament\Resources\PengujianBenihResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPengujianBenih extends EditRecord
{
    protected static string $resource = PengujianBenihResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
