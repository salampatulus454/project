<?php

namespace App\Filament\Resources\DetailhotelResource\Pages;

use App\Filament\Resources\DetailhotelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDetailhotel extends EditRecord
{
    protected static string $resource = DetailhotelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
