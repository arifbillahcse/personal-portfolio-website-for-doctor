<?php

namespace App\Filament\Resources\DoctorProfileResource\Pages;

use App\Filament\Resources\DoctorProfileResource;
use App\Models\DoctorProfile;
use Filament\Resources\Pages\EditRecord;

/**
 * There is exactly one doctor profile, so this page always edits it.
 */
class EditDoctorProfile extends EditRecord
{
    protected static string $resource = DoctorProfileResource::class;

    public function mount(int|string|null $record = null): void
    {
        parent::mount(DoctorProfile::current()->getKey());
    }

    public function getTitle(): string
    {
        return 'Doctor profile';
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    protected function getRedirectUrl(): ?string
    {
        return null; // stay on the form after saving
    }
}
