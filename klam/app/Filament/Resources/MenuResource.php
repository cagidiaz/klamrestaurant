<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Filament\Resources\MenuResource\RelationManagers;
use App\Models\Menu;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Forms\Components\{
    Section,
    FileUpload,
    Repeater,
    RichEditor,
    TextInput,
    Textarea,
    DateTimePicker,
    Select,
    Toggle
};
use Illuminate\Support\Str;
use Filament\Tables\Filters\{Filter};
use Filament\Tables\Columns\{TextColumn, ImageColumn, IconColumn};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\Concerns\Translatable;

class MenuResource extends Resource
{
    use Translatable;
    protected static ?string $navigationLabel = 'Menus';
    protected static ?string $label = 'menu';
    protected static ?string $pluralLabel = 'menus';
    protected static ?string $model = Menu::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make('General')
                ->description('Rellena la información del menú')
                ->schema([

                    TextInput::make('name')->label('Título')->required(),
                    
                ])->columns(1),
            Section::make('Media')
                ->description('Formatos permitidos de imagen: jpg y png. Tamaño máximo para imagen 1Mb.')

                ->schema([
                    FileUpload::make('imagecover')
                        ->label('Imagen portada')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png'])
                        ->maxSize(1024)
                        ->required(),
                    FileUpload::make('attachment')
                        ->label('Archivo Pdf')
                        ->image()
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(4024)
                        ->required(),
                    
                ])->columns(1),

            Section::make('Posición')
                ->description('Entre la posición del menú (opcional)')
                ->schema([
                    TextInput::make('position')->label('Posición')
                        ->numeric(),
                ])->columns(1),
            Section::make('Visibilidad')
                ->description('Controla la visualización de esta entrada')
                ->schema([
                    Toggle::make('status')->label('Visibilidad')->default(1),
                ])->columns(1)
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            ImageColumn::make('imagecover')->label('Imagen')->height(50),
            TextColumn::make('name')->label('Título')->searchable(),
            IconColumn::make('status')
                ->label('Visibilidad')
                ->trueIcon('heroicon-o-badge-check')
                ->falseIcon('heroicon-o-x-circle')->sortable(),
        ])->defaultSort('position', 'asc')
        ->filters([
            Filter::make('status')
                ->query(fn (Builder $query): Builder => $query->whereNotNull('status')),
        ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }   
    public static function getTranslatableLocales(): array
    {
        return ['ca', 'es'];
    }   
}
