<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\ChamberResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Chamber;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ChamberResource extends Resource
{
    use AdminOnly;

    public const WEEKDAYS = [6 => 'Saturday', 0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'];

    protected static ?string $model = Chamber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Practice';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Chambers & hours';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("name.$l")->label('Chamber name')->required($required)->maxLength(160),
                TextInput::make("room.$l")->label('Room / floor')->placeholder('Room 610 (Lift 5)')->maxLength(80),
                Textarea::make("address.$l")->label('Address')->rows(2)->required($required)->maxLength(300),
                Textarea::make("notes.$l")->label('Notes for patients')->rows(2)->maxLength(300)
                    ->helperText('e.g. "Closed on Friday" or directions.'),
            ]),
            Section::make('Opening hours')
                ->description('Times are Bangladesh time. Days not listed are shown as closed.')
                ->schema([
                    Repeater::make('schedule')->hiddenLabel()
                        ->schema([
                            Select::make('day')->options(self::WEEKDAYS)->required()->distinct(),
                            TimePicker::make('opens')->seconds(false)->required(),
                            TimePicker::make('closes')->seconds(false)->required()->after('opens'),
                        ])
                        ->columns(3)
                        ->defaultItems(0)
                        ->addActionLabel('Add a day')
                        ->reorderable(false),
                ]),
            Section::make('Contact & map')->columns(2)->schema([
                TagsInput::make('phones')->label('Serial phone numbers')->required()
                    ->placeholder('01XXXXXXXXX')
                    ->nestedRecursiveRules(['regex:/^01[3-9]\d{8}$/'])
                    ->helperText('11-digit mobile numbers, e.g. 01790118855.')
                    ->columnSpanFull(),
                TextInput::make('map_url')->label('Google Maps link')->url()->maxLength(500)->columnSpanFull(),
                TextInput::make('latitude')->numeric()->minValue(-90)->maxValue(90)
                    ->helperText('Optional. Set latitude and longitude for an exact pin on the website map; otherwise the English address is used.'),
                TextInput::make('longitude')->numeric()->minValue(-180)->maxValue(180),
                Toggle::make('is_published')->label('Show on website')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->weight('bold')->wrap(),
                TextColumn::make('room'),
                TextColumn::make('phones')->badge(),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChambers::route('/'),
            'create' => Pages\CreateChamber::route('/create'),
            'edit' => Pages\EditChamber::route('/{record}/edit'),
        ];
    }
}
