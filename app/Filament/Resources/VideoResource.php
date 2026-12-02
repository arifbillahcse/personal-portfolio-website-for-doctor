<?php

namespace App\Filament\Resources;

use App\Enums\VideoPlatform;
use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\VideoResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Video;
use App\Support\VideoUrl;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class VideoResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlayCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Media & reviews';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Video')->columns(2)->schema([
                Select::make('platform')->options(VideoPlatform::class)->required()->live()->default(VideoPlatform::YouTube),
                DatePicker::make('recorded_at')->label('Date (optional)'),
                TextInput::make('url')->label('Video link')->url()->required()->maxLength(500)->columnSpanFull()
                    ->helperText('Paste the full link from YouTube or Facebook.')
                    ->rule(fn (Get $get) => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                        $platform = $get('platform');
                        $platform = $platform instanceof VideoPlatform ? $platform : VideoPlatform::tryFrom((string) $platform);

                        if ($platform === VideoPlatform::YouTube && ! VideoUrl::youtubeId($value)) {
                            $fail('This does not look like a YouTube video link.');
                        }
                        if ($platform === VideoPlatform::Facebook && ! preg_match('~^https://(www\.|m\.)?(facebook\.com|fb\.watch)/~i', (string) $value)) {
                            $fail('This does not look like a Facebook video link.');
                        }
                    }),
                Toggle::make('is_featured')->label('Feature on homepage'),
                Toggle::make('is_published')->label('Show on website')->default(true),
            ]),
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("title.$l")->label('Title')->required($required)->maxLength(160),
                Textarea::make("description.$l")->label('Short description')->rows(2)->maxLength(400),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('thumbnail')->state(fn (Video $record) => $record->thumbnailUrl())->label('')->width(96)->height(54),
                TextColumn::make('title')->weight('bold')->wrap()->searchable(query: Translatable::search(['title'])),
                TextColumn::make('platform')->badge(),
                IconColumn::make('is_featured')->label('Homepage')->boolean(),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'),
            'edit' => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
