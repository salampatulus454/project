<?php

namespace App\Filament\Resources\DetailhotelResource\Pages;

use App\Filament\Resources\DetailhotelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDetailhotels extends ListRecords
{
    protected static string $resource = DetailhotelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
