<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnly;
use App\Models\DoctorProfile;
use App\Settings\GeneralSettings;
use BackedEnum;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * A printable A5 poster for the chamber desk: patients scan the QR code
 * to leave a Google review. Real reviews on Google are what help the
 * "best chest specialist in Dhaka" searches most.
 */
class ReviewQrPoster extends Page
{
    use AdminOnly;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Media & reviews';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Review QR poster';

    protected static ?string $title = 'Review QR poster';

    protected static ?string $slug = 'review-qr-poster';

    protected string $view = 'filament.pages.review-qr-poster';

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $url = app(GeneralSettings::class)->google_reviews_url;
        $doctor = DoctorProfile::current();

        return [
            'url' => $url,
            'qr' => $url ? self::qrSvg($url) : null,
            'nameEn' => $doctor->getTranslation('title_prefix', 'en').' '.$doctor->getTranslation('name', 'en'),
            'nameBn' => trim($doctor->getTranslation('title_prefix', 'bn', false).' '.$doctor->getTranslation('name', 'bn', false)),
            'settingsUrl' => ManageGeneralSettings::getUrl(),
        ];
    }

    public static function qrSvg(string $data): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
        ]);

        return (new QRCode($options))->render($data);
    }
}
