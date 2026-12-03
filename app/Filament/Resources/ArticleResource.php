<?php

namespace App\Filament\Resources;

use App\Enums\ArticleStatus;
use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\Article;
use App\Models\ArticleCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use UnitEnum;

class ArticleResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Health articles';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Articles';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("title.$l")->label('Title')->required($required)->maxLength(160)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state, string $operation) use ($required): void {
                        if ($required && $operation === 'create' && $state) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                Textarea::make("excerpt.$l")->label('Summary')->rows(2)->maxLength(300),
                RichEditor::make("body.$l")->label('Article')->required($required),
                Section::make('Search engines')->collapsed()->schema([
                    TextInput::make("seo_title.$l")->label('SEO title')->maxLength(70),
                    Textarea::make("seo_description.$l")->label('SEO description')->rows(2)->maxLength(160),
                ]),
            ]),
            Section::make('Publishing')->columns(2)->schema([
                TextInput::make('slug')->label('URL slug')->required()->alphaDash()->maxLength(160)->unique(ignoreRecord: true),
                Select::make('article_category_id')->label('Category')
                    ->options(fn () => ArticleCategory::orderBy('sort_order')->get()->pluck('name', 'id')),
                Select::make('status')->options(ArticleStatus::class)->required()->default(ArticleStatus::Draft),
                DateTimePicker::make('published_at')->label('Publish date')->seconds(false)
                    ->helperText('Future dates schedule the article.'),
                DateTimePicker::make('medically_reviewed_at')->label('Reviewed by the doctor on')->seconds(false)
                    ->helperText('Shown as "Medically reviewed" — only set after the doctor has checked it.'),
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->imageEditor()->maxSize(5120),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')->weight('bold')->wrap()->searchable(query: Translatable::search(['title'])),
                TextColumn::make('category.name')->label('Category'),
                TextColumn::make('status')->badge(),
                TextColumn::make('published_at')->dateTime('d M Y')->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(ArticleStatus::class)])
            ->recordActions([
                ActionGroup::make(collect(config('site.locales'))->map(
                    fn (array $meta, string $locale) => Action::make('preview_'.$locale)
                        ->label('Preview ('.$meta['native'].')')
                        ->icon(Heroicon::OutlinedEye)
                        // Signed, 2-hour link: lets the doctor read a draft before it is published.
                        ->url(fn (Article $record) => URL::temporarySignedRoute(
                            $locale.'.articles.preview', now()->addHours(2), ['slug' => $record->slug],
                        ))
                        ->openUrlInNewTab(),
                )->values()->all())
                    ->label('Preview')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->button(),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
