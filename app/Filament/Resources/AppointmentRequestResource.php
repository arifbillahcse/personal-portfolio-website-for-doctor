<?php

namespace App\Filament\Resources;

use App\Actions\ConfirmAppointment;
use App\Enums\AppointmentStatus;
use App\Enums\Gender;
use App\Enums\VisitType;
use App\Filament\Resources\AppointmentRequestResource\Pages;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Settings\GeneralSettings;
use App\Support\BangladeshPhone;
use BackedEnum;
use Filament\Actions\Action;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Serial requests from the website (Phase 4) and phone bookings staff add
 * by hand. Available to admins and staff; only admins can delete.
 */
class AppointmentRequestResource extends Resource
{
    protected static ?string $model = AppointmentRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Appointments';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Serial requests';

    protected static ?string $modelLabel = 'serial request';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getNavigationBadge(): ?string
    {
        $pending = AppointmentRequest::pending()->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Patient')->columns(2)->schema([
                TextInput::make('patient_name')->required()->maxLength(120),
                TextInput::make('phone')->label('Mobile number')->tel()->required()
                    ->placeholder('01XXXXXXXXX')
                    ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                        if (BangladeshPhone::normalize((string) $value) === null) {
                            $fail('Enter a valid Bangladeshi mobile number, e.g. 01712345678.');
                        }
                    })
                    ->dehydrateStateUsing(fn (?string $state) => BangladeshPhone::normalize($state) ?? $state),
                TextInput::make('age')->numeric()->minValue(0)->maxValue(120),
                Select::make('gender')->options(Gender::class),
                Select::make('visit_type')->options(VisitType::class)->required()->default(VisitType::New),
                DatePicker::make('preferred_date')->required()->native(false)->displayFormat('D, d M Y'),
                Select::make('chamber_id')->label('Chamber')
                    ->options(fn () => Chamber::ordered()->get()->pluck('name', 'id'))
                    ->default(fn () => Chamber::ordered()->value('id')),
                Textarea::make('problem')->label('Main problem')->rows(3)->maxLength(1000)->columnSpanFull(),
            ]),
            Section::make('Handling')->columns(2)->schema([
                Select::make('status')->options(AppointmentStatus::class)->required()->default(AppointmentStatus::Pending)
                    ->helperText('Use the "Confirm" button in the list to also text the patient.'),
                TextInput::make('serial_number')->numeric()->minValue(1)->maxValue(999),
                Textarea::make('staff_notes')->rows(3)->maxLength(2000)->columnSpanFull()
                    ->helperText('Internal only. Never shown to patients.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('60s')
            ->columns([
                TextColumn::make('reference')->searchable()->copyable()->fontFamily('mono')->size('sm')->toggleable(),
                TextColumn::make('patient_name')->label('Patient')->weight('bold')->searchable()
                    ->description(fn (AppointmentRequest $r) => collect([
                        $r->age ? $r->age.' y' : null,
                        $r->gender?->getLabel(),
                        $r->visit_type?->getLabel(),
                    ])->filter()->implode(' · ')),
                TextColumn::make('phone')->searchable()
                    ->url(fn (AppointmentRequest $r) => 'tel:'.BangladeshPhone::toE164($r->phone)),
                TextColumn::make('preferred_date')->label('Preferred day')->date('D, d M')->sortable(),
                TextColumn::make('status')->badge()->sortable()
                    ->description(fn (AppointmentRequest $r) => $r->cancelled_by_patient_at ? 'by patient (SMS link)' : null),
                TextColumn::make('serial_number')->label('Serial')->placeholder('—')
                    ->icon(fn (AppointmentRequest $r) => $r->confirmation_sms_sent_at || $r->reminder_sms_sent_at ? Heroicon::OutlinedChatBubbleBottomCenterText : null)
                    ->tooltip(fn (AppointmentRequest $r) => collect([
                        $r->confirmation_sms_sent_at ? 'Confirmation SMS sent '.$r->confirmation_sms_sent_at->diffForHumans() : null,
                        $r->reminder_sms_sent_at ? 'Reminder SMS sent '.$r->reminder_sms_sent_at->diffForHumans() : null,
                    ])->filter()->implode(' · ') ?: null),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(AppointmentStatus::class)->multiple(),
                Filter::make('upcoming')->label('Today and later')
                    ->query(fn (Builder $q) => $q->whereDate('preferred_date', '>=', now(config('site.timezone'))->toDateString()))
                    ->default(),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->label('Confirm')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (AppointmentRequest $r) => $r->status === AppointmentStatus::Pending)
                    ->schema([
                        TextInput::make('serial_number')->label('Serial number')->numeric()->minValue(1)->maxValue(999)->required(),
                        Toggle::make('send_sms')->label('Text the serial number to the patient')
                            ->default(true)
                            ->visible(fn () => app(GeneralSettings::class)->sms_confirmations_enabled)
                            ->helperText(fn (AppointmentRequest $r) => 'Preview: '.app(ConfirmAppointment::class)->message($r, '#')),
                    ])
                    ->action(function (AppointmentRequest $r, array $data): void {
                        app(ConfirmAppointment::class)->handle($r, (int) $data['serial_number'], auth()->user(), (bool) ($data['send_sms'] ?? false));
                    })
                    ->successNotificationTitle('Serial confirmed'),
                Action::make('complete')
                    ->label('Seen')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('gray')
                    ->visible(fn (AppointmentRequest $r) => $r->status === AppointmentStatus::Confirmed)
                    ->requiresConfirmation()
                    ->action(fn (AppointmentRequest $r) => $r->update(['status' => AppointmentStatus::Completed, 'handled_by' => auth()->id()])),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointmentRequests::route('/'),
            'create' => Pages\CreateAppointmentRequest::route('/create'),
            'edit' => Pages\EditAppointmentRequest::route('/{record}/edit'),
        ];
    }
}
