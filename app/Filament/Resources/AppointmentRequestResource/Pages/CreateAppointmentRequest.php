<?php

namespace App\Filament\Resources\AppointmentRequestResource\Pages;

use App\Filament\Resources\AppointmentRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointmentRequest extends CreateRecord
{
    protected static string $resource = AppointmentRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Added by staff from the admin panel, usually a phone booking.
        $data['handled_by'] = auth()->id();
        $data['locale'] = 'bn';

        return $data;
    }
}
