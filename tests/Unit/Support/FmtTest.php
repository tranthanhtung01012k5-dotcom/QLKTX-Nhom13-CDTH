<?php

namespace Tests\Unit\Support;

use App\Support\Fmt;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FmtTest extends TestCase
{
    #[DataProvider('provideCurrencyValues')]
    public function test_vnd_formats_amounts_correctly(float|int|string|null $input, string $expected): void
    {
        $result = Fmt::vnd($input);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{float|int|string|null, string}>
     */
    public static function provideCurrencyValues(): array
    {
        return [
            'positive integer' => [150000, '150.000 ₫'],
            'numeric string' => ['2500000', '2.500.000 ₫'],
            'zero' => [0, '0 ₫'],
            'null falls back to zero' => [null, '0 ₫'],
            'decimal rounds to nearest dong' => [1234.6, '1.235 ₫'],
            'negative value' => [-50000, '-50.000 ₫'],
        ];
    }

    #[DataProvider('provideDateValues')]
    public function test_date_formats_inputs_correctly(Carbon|string|null $input, string $format, string $expected): void
    {
        $result = Fmt::date($input, $format);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{Carbon|string|null, string, string}>
     */
    public static function provideDateValues(): array
    {
        return [
            'standard date string' => ['2026-10-18', 'd/m/Y', '18/10/2026'],
            'custom format' => ['2026-10-18', 'Y-m', '2026-10'],
            'carbon instance' => [Carbon::create(2026, 1, 5, 14, 30), 'd/m/Y', '05/01/2026'],
            'null returns em dash' => [null, 'd/m/Y', '—'],
            'empty string returns em dash' => ['', 'd/m/Y', '—'],
        ];
    }

    public function test_date_throws_exception_for_invalid_date_string(): void
    {
        $this->expectException(InvalidFormatException::class);

        Fmt::date('not-a-valid-date');
    }

    public function test_datetime_formats_date_and_time_or_returns_em_dash(): void
    {
        $carbonDate = Carbon::create(2026, 11, 2, 9, 5);

        $this->assertSame('02/11/2026 09:05', Fmt::datetime($carbonDate));
        $this->assertSame('18/10/2026 14:45', Fmt::datetime('2026-10-18 14:45:00'));
        $this->assertSame('—', Fmt::datetime(null));
        $this->assertSame('—', Fmt::datetime(''));
    }

    #[DataProvider('provideNamesForInitials')]
    public function test_initials_extracts_last_word_initial_or_question_mark(?string $name, string $expected): void
    {
        $result = Fmt::initials($name);

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{?string, string}>
     */
    public static function provideNamesForInitials(): array
    {
        return [
            'full vietnamese name' => ['Nguyễn Văn An', 'A'],
            'name with extra whitespace' => ['  Trần   Minh   Quân  ', 'Q'],
            'single word with diacritic' => ['đức', 'Đ'],
            'empty string' => ['', '?'],
            'whitespace only' => ['   ', '?'],
            'null' => [null, '?'],
        ];
    }
}
