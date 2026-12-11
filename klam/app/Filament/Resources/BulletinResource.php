<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BulletinResource\Pages;
use App\Filament\Resources\BulletinResource\RelationManagers;
use App\Models\Bulletin;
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

class BulletinResource extends Resource
{
    use Translatable;
    protected static ?string $navigationLabel = 'Notícias';
    protected static ?string $label = 'noticia';
    protected static ?string $pluralLabel = 'noticias';
    protected static ?string $model = Bulletin::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('General')
                    ->description('Rellena la información de la notícia')
                    ->schema([

                        TextInput::make('name')->label('Título')->required()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug'),
                        
                        RichEditor::make('text')
                            ->label('Texto')
                            ->disableAllToolbarButtons()
                            ->enableToolbarButtons([
                                'bold',
                                'link',
                                'codeBlock',
                                'italic'
                            ]),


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
                      


                    ])->columns(1),

                Section::make('Fecha publicación')
                    ->description('Entra la fecha de publicación')
                    ->schema([
                        DateTimePicker::make('published_at')->label('Fecha')->withoutSeconds()
                    ])->columns(1),
                Section::make('SEO')
                    ->description('Entra información sobre el SEO')
                    ->schema([
                        TextInput::make('metatitle')->label('Meta-title'),
                        Textarea::make('metadescription')->label('Meta-description')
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
        ])->defaultSort('published_at', 'desc')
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
            'index' => Pages\ListBulletins::route('/'),
            'create' => Pages\CreateBulletin::route('/create'),
            'edit' => Pages\EditBulletin::route('/{record}/edit'),
        ];
    }  
    public static function getTranslatableLocales(): array
    {
        return ['ca', 'es'];
    }  
}
