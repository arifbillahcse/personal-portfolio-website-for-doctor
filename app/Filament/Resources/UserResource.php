<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use BackedEnum;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;
use UnitEnum;

class UserResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Admin users';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('username')->label('Username (for login)')
                ->required()->maxLength(30)
                // Checked in lower case, as it is saved: "Reception" is stored as "reception".
                ->rule(fn (?User $record) => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                    $username = strtolower(trim((string) $value));
                    if (! preg_match('/^[a-z0-9._-]{3,30}$/', $username)) {
                        $fail('Use 3–30 letters, numbers, dot, dash or underscore (no spaces).');
                    } elseif (User::where('username', $username)->whereKeyNot($record?->getKey())->exists()) {
                        $fail('That username is already taken.');
                    }
                })
                ->dehydrateStateUsing(fn (?string $state) => strtolower(trim((string) $state)))
                ->extraInputAttributes(['autocapitalize' => 'none', 'spellcheck' => 'false'])
                ->helperText('3–30 letters, numbers, dot, dash or underscore. Saved in lower case.'),
            TextInput::make('email')->email()->required()->maxLength(190)->unique(ignoreRecord: true)
                ->helperText('Used for "Forgot password?". Can also be typed instead of the username.'),
            Select::make('role')->options(UserRole::class)->required()->default(UserRole::Staff)
                ->disabled(fn (?User $record) => $record?->is(auth()->user()))
                ->helperText(fn (?User $record) => $record?->is(auth()->user()) ? 'You cannot change your own role.' : null),
            TextInput::make('password')->password()->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->rule(Password::min(12)->letters()->numbers())
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Leave empty to keep the current password.' : 'At least 12 characters with letters and numbers.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('bold')->searchable(),
                TextColumn::make('username')->searchable()->fontFamily('mono'),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge(),
                TextColumn::make('created_at')->date()->label('Added'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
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
