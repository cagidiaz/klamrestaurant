<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BulletinResource;
use App\Filament\Resources\MenuResource;
use App\Filament\Resources\SlideResource;
use App\Models\Bulletin;
use App\Models\Menu;
use App\Models\Slide;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KlamStatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $menuStats = Menu::query()
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END), 0) as active')
            ->first();

        $slideStats = Slide::query()
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END), 0) as active')
            ->first();

        $bulletinStats = Bulletin::query()
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END), 0) as active')
            ->first();

        $menusTotal = (int) $menuStats->total;
        $menusActive = (int) $menuStats->active;

        $slidesTotal = (int) $slideStats->total;
        $slidesActive = (int) $slideStats->active;

        $bulletinsTotal = (int) $bulletinStats->total;
        $bulletinsActive = (int) $bulletinStats->active;

        return [
            Stat::make('Menús activos', "{$menusActive} / {$menusTotal}")
                ->description('Cartas y PDFs visibles en la web')
                ->descriptionIcon('heroicon-m-document-text')
                ->color($menusActive > 0 ? 'success' : 'gray')
                ->url(MenuResource::getUrl('index')),

            Stat::make('Sliders activos', "{$slidesActive} / {$slidesTotal}")
                ->description('Imágenes en el carrusel de portada')
                ->descriptionIcon('heroicon-m-photo')
                ->color($slidesActive > 0 ? 'primary' : 'warning')
                ->url(SlideResource::getUrl('index')),

            Stat::make('Noticias publicadas', "{$bulletinsActive} / {$bulletinsTotal}")
                ->description('Entradas visibles en actualidad')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color($bulletinsActive > 0 ? 'info' : 'gray')
                ->url(BulletinResource::getUrl('index')),
        ];
    }
}
