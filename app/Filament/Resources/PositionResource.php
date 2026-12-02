<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\PositionResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Position;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PositionResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Position::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Doctor profile';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Career & positions';

    public static function form(Schema $schema): Schema
    {
        $year = fn (string $name) => TextInput::make($name)->numeric()->minValue(1950)->maxValue((int) date('Y'));

        return $schema->components([
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("title.$l")->label('Position')->placeholder('Head of Department, Respiratory Medicine')->required($required)->maxLength(200),
                TextInput::make("institution.$l")->label('Institution')->required($required)->maxLength(200),
                Textarea::make("description.$l")->label('Short description')->rows(2)->maxLength(400),
            ]),
            Section::make()->columns(3)->schema([
                $year('start_year')->label('From (year)'),
                $year('end_year')->label('To (year)'),
                Toggle::make('is_current')->label('Current position')->inline(false),
                Toggle::make('is_highlighted')->label('Highlight on homepage')->inline(false),
                Toggle::make('is_published')->label('Show on website')->default(true)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->weight('bold')->wrap()->searchable(query: Translatable::search(['title', 'institution'])),
                TextColumn::make('institution')->wrap(),
                TextColumn::make('start_year')->label('From'),
                TextColumn::make('end_year')->label('To'),
                IconColumn::make('is_highlighted')->label('Homepage')->boolean(),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPositions::route('/'),
            'create' => Pages\CreatePosition::route('/create'),
            'edit' => Pages\EditPosition::route('/{record}/edit'),
        ];
    }
}
