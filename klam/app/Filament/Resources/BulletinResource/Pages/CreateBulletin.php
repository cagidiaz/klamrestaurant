<?php

namespace App\Filament\Resources\BulletinResource\Pages;

use App\Filament\Resources\BulletinResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBulletin extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;
    protected static string $resource = BulletinResource::class;
    protected function getActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
           
        ];
    }
}
