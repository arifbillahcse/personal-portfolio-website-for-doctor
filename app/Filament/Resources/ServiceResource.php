<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ServiceResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Practice';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Services / conditions';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("title.$l")->label('Condition / service name')->required($required)->maxLength(120)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state, string $operation) use ($required): void {
                        if ($required && $operation === 'create' && $state) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                Textarea::make("summary.$l")->label('Short summary (cards)')->rows(2)->required($required)->maxLength(220),
                RichEditor::make("body.$l")->label('Page content')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                Textarea::make("symptoms.$l")->label('Common symptoms (one per line)')->rows(4),
                Section::make('Search engines')->collapsed()->schema([
                    TextInput::make("seo_title.$l")->label('SEO title')->maxLength(70)->helperText('About 50–60 characters. Leave empty to use the name.'),
                    Textarea::make("seo_description.$l")->label('SEO description')->rows(2)->maxLength(160),
                ]),
            ]),
            Section::make('Settings')->columns(2)->schema([
                TextInput::make('slug')->label('URL slug')->required()->alphaDash()->maxLength(120)
                    ->unique(ignoreRecord: true)
                    ->helperText('Part of the page address, e.g. /services/asthma. Changing it breaks old links.'),
                Select::make('icon')->options(Service::ICONS)->required()->default('lungs'),
                Toggle::make('is_featured')->label('Show on homepage')->default(true),
                Toggle::make('is_published')->label('Show on website')->default(true),
                DatePicker::make('reviewed_at')->label('Content checked by the doctor on')
                    ->helperText('Set this only after the doctor has read and approved this page. The site then shows "Medically reviewed".')
                    ->maxDate(now()),
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')
                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->imageEditor()->maxSize(5120)->columnSpanFull()
                    ->helperText('Optional page image. JPG/PNG/WebP up to 5 MB; resized automatically.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->weight('bold')->searchable(query: Translatable::search(['title', 'summary'])),
                TextColumn::make('slug')->color('gray'),
                IconColumn::make('is_featured')->label('Homepage')->boolean(),
                IconColumn::make('is_published')->label('Shown')->boolean(),
                TextColumn::make('reviewed_at')->label('Doctor reviewed')->date('d M Y')->placeholder('Not yet')->color(fn ($state) => $state ? null : 'warning'),
                TextColumn::make('updated_at')->since()->label('Updated'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
