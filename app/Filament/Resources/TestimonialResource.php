<?php

namespace App\Filament\Resources;

use App\Enums\TestimonialSource;
use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Media & reviews';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Patient reviews';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Review')->columns(2)->schema([
                TextInput::make('display_name')->label('Name to show')->required()->maxLength(100)
                    ->helperText('Exactly as the patient agreed, e.g. "Rahim U." or initials.'),
                Select::make('locale')->label('Language')->options(collect(config('site.locales'))->map(fn ($m) => $m['name']))->required()->default('bn'),
                Textarea::make('body')->label('Review text')->rows(4)->required()->maxLength(1500)->columnSpanFull()
                    ->helperText('Copy the patient\'s words. Do not add diagnoses or other health details.'),
                Select::make('rating')->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★']),
                Select::make('source')->options(TestimonialSource::class)->required()->default(TestimonialSource::InPerson),
                TextInput::make('source_url')->label('Link to original (optional)')->url()->maxLength(500),
                DatePicker::make('received_at')->label('Date received'),
            ]),
            Section::make('Consent & publishing')
                ->description('A review is only shown on the website when patient consent is recorded.')
                ->columns(2)
                ->schema([
                    Toggle::make('consent_given')->label('Patient gave consent to publish')->live(),
                    Toggle::make('is_published')->label('Show on website')
                        ->disabled(fn (Get $get) => ! $get('consent_given'))
                        ->dehydrated()
                        ->rule(fn (Get $get) => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                            if ($value && ! $get('consent_given')) {
                                $fail('Record the patient\'s consent before publishing.');
                            }
                        }),
                    Textarea::make('consent_note')->label('How was consent given?')->rows(2)->maxLength(500)->columnSpanFull()
                        ->placeholder('e.g. Written consent form, 12 Dec 2026, kept at chamber.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('display_name')->label('Name')->weight('bold')->searchable(),
                TextColumn::make('body')->limit(80)->wrap()->searchable(),
                TextColumn::make('rating')->formatStateUsing(fn (?int $state) => $state ? str_repeat('★', $state) : '—'),
                TextColumn::make('source')->badge(),
                IconColumn::make('consent_given')->label('Consent')->boolean(),
                IconColumn::make('is_published')->label('Shown')->boolean(),
            ])
            ->filters([TernaryFilter::make('consent_given')->label('Consent recorded')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
