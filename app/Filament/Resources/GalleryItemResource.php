<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\GalleryItemResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\GalleryItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class GalleryItemResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = GalleryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Media & reviews';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Photo gallery';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                SpatieMediaLibraryFileUpload::make('image')->collection('image')->required()
                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->imageEditor()->maxSize(8192)->columnSpanFull()
                    ->helperText('Do not upload photos that show patients without their written consent.'),
                DatePicker::make('taken_at')->label('Date (optional)'),
                Toggle::make('is_published')->label('Show on website')->default(true)->inline(false),
            ]),
            Translatable::tabs(fn (string $l) => [
                TextInput::make("caption.$l")->label('Caption')->maxLength(200),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->collection('image')->conversion('thumb')->height(60),
                TextColumn::make('caption')->wrap(),
                TextColumn::make('taken_at')->date()->visibleFrom('md'),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            // Delete sits in plain sight on every row and, once photos are ticked, as its own button,
            // not inside a "Bulk actions" menu (on a phone, where the row buttons are scrolled off to
            // the right, ticking a photo is the quick way). Deleting also removes the files.
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->modalHeading('Delete this photo?')
                    ->modalDescription('It is removed from the website and deleted from the server. This cannot be undone.'),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->label('Delete selected')
                    ->modalHeading('Delete the selected photos?')
                    ->modalDescription('They are removed from the website and deleted from the server. This cannot be undone.'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryItems::route('/'),
            'create' => Pages\CreateGalleryItem::route('/create'),
            'edit' => Pages\EditGalleryItem::route('/{record}/edit'),
        ];
    }
}
