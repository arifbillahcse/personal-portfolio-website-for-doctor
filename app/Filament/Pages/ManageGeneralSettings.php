<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnly;
use App\Rules\BangladeshLandline;
use App\Settings\GeneralSettings;
use App\Support\BangladeshPhone;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageGeneralSettings extends SettingsPage
{
    use AdminOnly;

    protected static string $settings = GeneralSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Contact & links';

    protected static ?string $title = 'Contact & links';

    protected static ?string $slug = 'settings/general';

    public function form(Schema $schema): Schema
    {
        $mobile = fn (string $name) => TextInput::make($name)->tel()->placeholder('01XXXXXXXXX')->regex('/^01[3-9]\d{8}$/')
            ->validationMessages(['regex' => 'Use an 11-digit Bangladeshi mobile number, e.g. 01790118855.']);

        return $schema->components([
            Section::make('Phone & email')->columns(2)->schema([
                $mobile('primary_phone')->label('Main serial number')->required(),
                $mobile('secondary_phone')->label('Second serial number'),
                TagsInput::make('landline_phones')->label('Landline numbers for serials')
                    ->placeholder('0222 6666 814')
                    ->nestedRecursiveRules([new BangladeshLandline])
                    ->dehydrateStateUsing(fn (?array $state): array => array_values(array_filter(array_map(BangladeshPhone::normalizeLandline(...), $state ?? []))))
                    ->helperText('Shown beside the two mobile numbers under "Call for serial & appointment". Type each number with its area code and press Enter.')
                    ->columnSpanFull(),
                $mobile('whatsapp_number')->label('WhatsApp number')->helperText('Leave empty to hide the WhatsApp button.'),
                TextInput::make('emergency_number')->label('Emergency number shown to patients')->required()->maxLength(10),
                TextInput::make('public_email')->label('Public email (optional)')->email(),
                TagsInput::make('notification_emails')->label('Send new serial requests to')
                    ->placeholder('name@example.com')
                    ->nestedRecursiveRules(['email'])
                    ->helperText('Staff who should get an email for each website request.'),
            ]),
            Section::make('SMS to patients')
                ->description('Needs an SMS gateway set up on the server (SMS_DRIVER=http in .env). '.(config('sms.driver') === 'http' ? 'Gateway: configured.' : 'Gateway: not configured — messages are only written to the log.').' Each message costs money.')
                ->columns(2)
                ->schema([
                    Toggle::make('sms_confirmations_enabled')->label('Offer confirmation SMS')
                        ->helperText('The "Confirm" button in Serial requests can text the patient their serial number.')
                        ->columnSpanFull(),
                    Toggle::make('sms_reminders_enabled')->label('Send a reminder the evening before')
                        ->helperText('Confirmed patients get their serial number, the time and a link to cancel if they cannot come. Bangla texts are 2 SMS parts.')
                        ->live(),
                    Select::make('sms_reminder_time')->label('Start sending at (Dhaka time)')
                        ->options(['17:00' => '5:00 PM', '18:00' => '6:00 PM', '19:00' => '7:00 PM', '20:00' => '8:00 PM', '21:00' => '9:00 PM'])
                        ->required()
                        ->selectablePlaceholder(false)
                        ->visible(fn (Get $get) => (bool) $get('sms_reminders_enabled'))
                        ->helperText('Patients who got their confirmation SMS the same day are not texted again.'),
                ]),
            Section::make('Links')->columns(2)->schema([
                TextInput::make('facebook_url')->label('Facebook page')->url(),
                TextInput::make('youtube_url')->label('YouTube channel')->url(),
                TextInput::make('chamber_website_url')->label('Chamber / hospital website')->url(),
                TextInput::make('google_reviews_url')->label('Google reviews link')->url()
                    ->helperText('From the Google Business Profile ("Share" → reviews).'),
            ]),
            Section::make('Announcement banner')
                ->description('Shown at the top of every page while filled in, e.g. holiday closures.')
                ->columns(2)
                ->schema([
                    TextInput::make('announcement_en')->label('English')->maxLength(160),
                    TextInput::make('announcement_bn')->label('বাংলা')->maxLength(160),
                ]),
        ]);
    }
}
