<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Usuarios';

    protected static ?string $modelLabel = 'usuario';

    protected static ?string $pluralModelLabel = 'usuarios';

    protected static ?string $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 10;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() === true;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() === true;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->isAdmin() === true;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() === true && $record->getKey() !== auth()->id();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Datos del usuario')
                    ->description('Información de acceso al panel de administración.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->confirmed()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->helperText(fn (string $operation): string => $operation === 'edit'
                                ? 'Déjala vacía si no deseas cambiar la contraseña actual.'
                                : 'Mínimo 8 caracteres.'),

                        TextInput::make('password_confirmation')
                            ->label('Confirmar contraseña')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->requiredWith('password')
                            ->dehydrated(false),
                    ])
                    ->columns(2),

                Section::make('Permisos y estado')
                    ->schema([
                        Toggle::make('is_admin')
                            ->label('Administrador')
                            ->helperText('Puede gestionar usuarios del panel.')
                            ->default(false)
                            ->disabled(fn (?User $record): bool => $record !== null && $record->id === auth()->id())
                            ->dehydrated(fn (?User $record): bool => $record === null || $record->id !== auth()->id()),

                        Toggle::make('is_active')
                            ->label('Activo')
                            ->helperText('Si se desactiva, no podrá iniciar sesión en el panel.')
                            ->default(true)
                            ->disabled(fn (?User $record): bool => $record !== null && $record->id === auth()->id())
                            ->dehydrated(fn (?User $record): bool => $record === null || $record->id !== auth()->id()),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('is_admin')
                    ->label('Rol')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Admin' : 'Editor')
                    ->color(fn (bool $state): string => $state ? 'primary' : 'gray')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Activo')
                    ->disabled(fn (User $record): bool => $record->id === auth()->id())
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Alta')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('id', 'asc')
            ->filters([
                TernaryFilter::make('is_admin')
                    ->label('Rol')
                    ->placeholder('Todos')
                    ->trueLabel('Administradores')
                    ->falseLabel('Editores'),

                TernaryFilter::make('is_active')
                    ->label('Estado')
                    ->placeholder('Todos')
                    ->trueLabel('Activos')
                    ->falseLabel('Inactivos'),
            ])
            ->actions([
                Tables\Actions\Action::make('changePassword')
                    ->label('Contraseña')
                    ->icon('heroicon-m-key')
                    ->color('warning')
                    ->modalHeading(fn (User $record): string => "Cambiar contraseña de {$record->name}")
                    ->modalSubmitActionLabel('Guardar contraseña')
                    ->form([
                        TextInput::make('new_password')
                            ->label('Nueva contraseña')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8)
                            ->confirmed(),
                        TextInput::make('new_password_confirmation')
                            ->label('Confirmar nueva contraseña')
                            ->password()
                            ->revealable()
                            ->required(),
                    ])
                    ->action(function (User $record, array $data): void {
                        $record->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        Notification::make()
                            ->title('Contraseña actualizada')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn (User $record): bool => $record->id !== auth()->id()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
