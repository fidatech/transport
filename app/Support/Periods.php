<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Quick periods for reports (this month, last month, this year, last year) in the calendar the
 * company uses: a Shamsi month and year (1 Hamal) or a Gregorian one. Dates come back as Y-m-d.
 */
class Periods
{
    /** @return array<string, array{label: string, from: string, to: string}> */
    public static function presets(?string $today = null): array
    {
        $today = Carbon::parse($today ?? today_iso());
        $month = self::month($today);
        $lastMonth = self::month(Carbon::parse($month[0])->subDay());
        $year = self::year($today);
        $lastYear = self::year(Carbon::parse($year[0])->subDay());

        return [
            'this_month' => ['label' => __('This month'), 'from' => $month[0], 'to' => $today->toDateString()],
            'last_month' => ['label' => __('Last month'), 'from' => $lastMonth[0], 'to' => $lastMonth[1]],
            'this_year' => ['label' => __('This year'), 'from' => $year[0], 'to' => $today->toDateString()],
            'last_year' => ['label' => __('Last year'), 'from' => $lastYear[0], 'to' => $lastYear[1]],
        ];
    }

    /** The first day of this year in the company's calendar. */
    public static function yearStart(?string $today = null): string
    {
        return self::year(Carbon::parse($today ?? today_iso()))[0];
    }

    /** First and last day of the month that holds $day. */
    private static function month(Carbon $day): array
    {
        if (calendar() !== 'shamsi') {
            return [$day->copy()->startOfMonth()->toDateString(), $day->copy()->endOfMonth()->toDateString()];
        }
        [$jy, $jm] = Shamsi::fromGregorian($day->year, $day->month, $day->day);
        $start = self::g(Shamsi::toGregorian($jy, $jm, 1));
        $next = $jm === 12 ? self::g(Shamsi::toGregorian($jy + 1, 1, 1)) : self::g(Shamsi::toGregorian($jy, $jm + 1, 1));

        return [$start, Carbon::parse($next)->subDay()->toDateString()];
    }

    /** First and last day of the year that holds $day. */
    private static function year(Carbon $day): array
    {
        if (calendar() !== 'shamsi') {
            return [$day->copy()->startOfYear()->toDateString(), $day->copy()->endOfYear()->toDateString()];
        }
        [$jy] = Shamsi::fromGregorian($day->year, $day->month, $day->day);

        return [self::g(Shamsi::toGregorian($jy, 1, 1)), Carbon::parse(self::g(Shamsi::toGregorian($jy + 1, 1, 1)))->subDay()->toDateString()];
    }

    private static function g(array $ymd): string
    {
        return sprintf('%04d-%02d-%02d', ...$ymd);
    }
}
