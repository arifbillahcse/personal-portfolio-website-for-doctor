<?php

namespace Tests\Unit;

use App\Support\BangladeshPhone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BangladeshPhoneTest extends TestCase
{
    /** @return array<string, array{string, ?string}> */
    public static function numbers(): array
    {
        return [
            'plain' => ['01790118855', '01790118855'],
            'spaced like the flyer' => ['01790 11 88 55', '01790118855'],
            'with +880' => ['+880 1790-118855', '01790118855'],
            'with 00880' => ['008801790118855', '01790118855'],
            'Bangla digits' => ['০১৭৯০১১৮৮৫৫', '01790118855'],
            'invalid operator digit' => ['01290118855', null],
            'too short' => ['0179011885', null],
            'landline' => ['029331234', null],
        ];
    }

    #[DataProvider('numbers')]
    public function test_normalize(string $input, ?string $expected): void
    {
        $this->assertSame($expected, BangladeshPhone::normalize($input));
    }

    public function test_format_matches_flyer_style_in_both_languages(): void
    {
        $this->assertSame('01790 11 88 55', BangladeshPhone::format('01790118855'));
        $this->assertSame('০১৭৯০ ১১ ৮৮ ৫৫', BangladeshPhone::format('01790118855', 'bn'));
        $this->assertSame('+8801790118855', BangladeshPhone::toE164('01790118855'));
    }
}
