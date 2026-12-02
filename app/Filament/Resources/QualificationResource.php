<?php

namespace App\Filament\Resources;

use App\Enums\QualificationType;
use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\QualificationResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Qualification;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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

class QualificationResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Qualification::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Doctor profile';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Degrees & fellowships';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(3)->schema([
                Select::make('type')->options(QualificationType::class)->required()->default(QualificationType::Degree),
                TextInput::make('year')->numeric()->minValue(1950)->maxValue((int) date('Y'))->helperText('Optional'),
                Toggle::make('is_published')->label('Show on website')->default(true)->inline(false),
            ]),
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("abbreviation.$l")->label('Short form')->placeholder('FRCP (Edin)')->required($required)->maxLength(60),
                TextInput::make("title.$l")->label('Full title')->placeholder('Fellow of the Royal College of Physicians of Edinburgh')->required($required)->maxLength(200),
                TextInput::make("awarding_body.$l")->label('Awarding body')->maxLength(200),
                TextInput::make("location.$l")->label('Place')->placeholder('Edinburgh, UK')->maxLength(100),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('abbreviation')->weight('bold')->searchable(query: Translatable::search(['abbreviation', 'title'])),
                TextColumn::make('title')->wrap(),
                TextColumn::make('type')->badge(),
                TextColumn::make('year'),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQualifications::route('/'),
            'create' => Pages\CreateQualification::route('/create'),
            'edit' => Pages\EditQualification::route('/{record}/edit'),
        ];
    }
}
