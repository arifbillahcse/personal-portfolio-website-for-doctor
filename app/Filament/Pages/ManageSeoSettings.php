<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnly;
use App\Settings\SeoSettings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSeoSettings extends SettingsPage
{
    use AdminOnly;

    protected static string $settings = SeoSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'SEO';

    protected static ?string $title = 'Search engine settings';

    protected static ?string $slug = 'settings/seo';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Indexing')->schema([
                Toggle::make('allow_indexing')->label('Allow Google to index this website')
                    ->helperText('Keep OFF on staging. Turn ON only when the real site launches on its final domain.'),
            ]),
            Section::make('Default title & description')
                ->description('Used on pages that do not have their own.')
                ->columns(2)
                ->schema([
                    TextInput::make('default_title_en')->label('Title (English)')->required()->maxLength(70),
                    TextInput::make('default_title_bn')->label('Title (বাংলা)')->required()->maxLength(70),
                    Textarea::make('default_description_en')->label('Description (English)')->rows(3)->required()->maxLength(160),
                    Textarea::make('default_description_bn')->label('Description (বাংলা)')->rows(3)->required()->maxLength(160),
                ]),
            Section::make('Google tools')->columns(2)->schema([
                TextInput::make('google_site_verification')->label('Search Console verification code')
                    ->helperText('Only the content="..." value of the meta tag.')->maxLength(100),
                TextInput::make('ga4_measurement_id')->label('Google Analytics 4 ID')->placeholder('G-XXXXXXXXXX')
                    ->regex('/^G-[A-Z0-9]{4,16}$/')->maxLength(20),
            ]),
        ]);
    }
}
