<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\MenuResource;
use App\Models\Menu;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class MenusTableWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Menús y cartas (PDF)';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Menu::query()
                    ->select(['id', 'name', 'imagecover', 'position', 'status'])
                    ->orderBy('position', 'asc')
            )
            ->reorderable('position')
            ->columns([
                Tables\Columns\ImageColumn::make('imagecover')
                    ->label('Portada')
                    ->height(40),
                Tables\Columns\TextColumn::make('name')
                    ->label('Título')
                    ->state(fn (Menu $record): string => $record->getTranslation('name', 'ca') ?: $record->getTranslation('name', 'es') ?: '—'),
                Tables\Columns\TextColumn::make('position')
                    ->label('Posición')
                    ->alignCenter(),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Visible'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Editar / PDF')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn (Menu $record): string => MenuResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
