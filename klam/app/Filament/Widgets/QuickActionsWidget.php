<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BulletinResource;
use App\Filament\Resources\MenuResource;
use App\Filament\Resources\SlideResource;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.quick-actions-widget';

    protected function getViewData(): array
    {
        return [
            'createMenuUrl' => MenuResource::getUrl('create'),
            'createBulletinUrl' => BulletinResource::getUrl('create'),
            'createSlideUrl' => SlideResource::getUrl('create'),
            'siteUrl' => url('/'),
        ];
    }
}
