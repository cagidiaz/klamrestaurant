<?php

namespace App\Filament\Resources\MenuResource\Pages;

use App\Filament\Resources\MenuResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMenu extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;
    protected static string $resource = MenuResource::class;
    protected function getActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
           
        ];
    }
}
