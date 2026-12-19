<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BulletinResource;
use App\Models\Bulletin;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBulletinsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Últimas noticias';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Bulletin::query()
                    ->select(['id', 'name', 'imagecover', 'published_at', 'status'])
                    ->orderByDesc('published_at')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('imagecover')
                    ->label('Portada')
                    ->height(40),
                Tables\Columns\TextColumn::make('name')
                    ->label('Título')
                    ->state(fn (Bulletin $record): string => $record->getTranslation('name', 'ca') ?: $record->getTranslation('name', 'es') ?: '—')
                    ->limit(50),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Publicación')
                    ->dateTime('d/m/Y H:i'),
                Tables\Columns\TextColumn::make('locales')
                    ->label('Idiomas')
                    ->badge()
                    ->state(function (Bulletin $record): array {
                        $locales = [];
                        if (filled($record->getTranslation('name', 'ca', false))) {
                            $locales[] = 'CA';
                        }
                        if (filled($record->getTranslation('name', 'es', false))) {
                            $locales[] = 'ES';
                        }

                        return $locales ?: ['—'];
                    })
                    ->color(fn (string $state): string => $state === '—' ? 'danger' : 'success'),
                Tables\Columns\IconColumn::make('status')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn (Bulletin $record): string => BulletinResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
