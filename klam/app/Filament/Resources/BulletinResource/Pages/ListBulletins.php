<?php

namespace App\Filament\Resources\BulletinResource\Pages;

use App\Filament\Resources\BulletinResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBulletins extends ListRecords
{
    use ListRecords\Concerns\Translatable;
    protected static string $resource = BulletinResource::class;

    protected function getActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            Actions\CreateAction::make(),
        ];
    }
}
