<?php

namespace App\Filament\Resources\GalleryItemResource\Pages;

use App\Filament\Resources\GalleryItemResource;
use App\Models\GalleryItem;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ListGalleryItems extends ListRecords
{
    protected static string $resource = GalleryItemResource::class;

    /** Temporary folder (on the local disk) for photos uploaded in bulk. */
    public const UPLOAD_DIR = 'gallery-bulk';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('bulkUpload')
                ->label('Add many photos')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->modalDescription('Select up to 30 photos at once. Captions can be added afterwards. Do not upload photos that show patients without their written consent.')
                ->schema([
                    FileUpload::make('photos')
                        ->hiddenLabel()
                        ->multiple()
                        ->maxFiles(30)
                        ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(8192)
                        ->disk('local')
                        ->directory(self::UPLOAD_DIR)
                        ->required(),
                    Toggle::make('publish')->label('Show on website straight away')->default(true),
                ])
                ->action(function (array $data): void {
                    $disk = Storage::disk('local');
                    $next = (int) GalleryItem::max('sort_order');
                    $count = 0;

                    foreach ($data['photos'] as $path) {
                        DB::transaction(function () use ($path, $data, $disk, &$next) {
                            $item = GalleryItem::create([
                                'is_published' => (bool) $data['publish'],
                                'sort_order' => ++$next,
                            ]);
                            $item->addMedia($disk->path($path))->toMediaCollection('image');
                        });
                        $count++;
                    }

                    Notification::make()->success()->title("{$count} photos added")->send();
                }),
            CreateAction::make()->label('Add one photo'),
        ];
    }
}
