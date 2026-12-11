<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SlideResource\Pages;
use App\Filament\Resources\SlideResource\RelationManagers;
use App\Models\Slide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms\Components\{
    Section,
    FileUpload,
    TextInput,
    Toggle
};
use Illuminate\Support\Str;
use Filament\Tables\Filters\{Filter};
use Filament\Tables\Columns\{TextColumn, ImageColumn, IconColumn};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\Concerns\Translatable;

class SlideResource extends Resource
{
    use Translatable;
    protected static ?string $navigationLabel = 'Sliders';
    protected static ?string $label = 'slide';
    protected static ?string $pluralLabel = 'sliders';
    protected static ?string $model = Slide::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Section::make('General')
                ->description('Rellena la información del slider')
                ->schema([

                    TextInput::make('title')->label('Título')->required()->maxLength(50),
                    TextInput::make('subtitle')->label('Subtítulo')->required()->maxLength(50),
                    TextInput::make('text')->label('Text')->required()->maxLength(160),
                    TextInput::make('textlink')->label('Texto del botón'),
                    TextInput::make('link')->label('Enlace del botón'),
                   


                ])->columns(1),
            Section::make('Media')
                ->description('Formatos permitidos de imagen: jpg y png. Tamaño máximo para imagen 1Mb.')

                ->schema([
                    FileUpload::make('image')
                        ->label('Imagen')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png'])
                        ->maxSize(1024)
                        ->required(),



                ])->columns(1),

           
            Section::make('Posición')
                ->description('Entra la posición')
                ->schema([
                    TextInput::make('position')->label('position'),
                 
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
            ImageColumn::make('image')->label('Imagen')->height(50),
            TextColumn::make('title')->label('Título')->searchable(),
            IconColumn::make('status')
                ->label('Visibilidad')
                ->boolean()
                ->sortable(),
        ])->defaultSort('position', 'asc')
        ->filters([
            Filter::make('status')
                ->query(fn (Builder $query): Builder => $query->whereNotNull('status')),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListSlides::route('/'),
            'create' => Pages\CreateSlide::route('/create'),
            'edit' => Pages\EditSlide::route('/{record}/edit'),
        ];
    }   
    public static function getTranslatableLocales(): array
    {
        return ['ca', 'es'];
    } 
}
