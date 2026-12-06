<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Resources\DoctorProfileResource\Pages;
use App\Filament\Support\Translatable;
use App\Models\DoctorProfile;
use BackedEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Single-record resource: the navigation item opens the edit form directly.
 */
class DoctorProfileResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = DoctorProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Doctor profile';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Profile & photo';

    protected static ?string $modelLabel = 'doctor profile';

    protected static ?string $slug = 'doctor-profile';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Portrait')->schema([
                SpatieMediaLibraryFileUpload::make('portrait')->collection('portrait')->hiddenLabel()
                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->imageEditor()->maxSize(8192)
                    ->helperText('A high-resolution, professional photo (at least 1200 px tall). Resized automatically.'),
            ]),
            Section::make('Homepage "About" photo')->collapsible()->schema([
                SpatieMediaLibraryFileUpload::make('about_photo')->collection('about_photo')->hiddenLabel()
                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->imageEditor()->maxSize(8192)
                    ->helperText('The doctor at work, shown large beside the About text on the homepage (at least 1600 px wide, face near the middle). Leave empty to use the bundled X-ray photo. No patients without their written consent.'),
            ]),
            Translatable::tabs(fn (string $l, bool $required) => [
                TextInput::make("title_prefix.$l")->label('Title')->placeholder('Prof. Dr.')->required($required)->maxLength(40),
                TextInput::make("name.$l")->label('Name')->required($required)->maxLength(120),
                TextInput::make("specialty.$l")->label('Specialty line')->required($required)->maxLength(160),
                Textarea::make("short_bio.$l")->label('Short introduction')->rows(3)->maxLength(300)
                    ->helperText('One or two sentences. Used on the homepage and in search results.'),
                RichEditor::make("bio.$l")->label('Full biography (About page)')
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList'], ['undo', 'redo']]),
            ]),
            Section::make('Registration')->columns(2)->schema([
                TextInput::make('registration_number')->label('BMDC registration no.')->maxLength(50),
                TextInput::make('practice_since_year')->label('In practice since (year)')->numeric()->minValue(1950)->maxValue((int) date('Y'))
                    ->helperText('Used to show "years of experience". Leave empty if unknown.'),
            ]),
        ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditDoctorProfile::route('/'),
        ];
    }
}
