<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeInterface;

final class JalaliDate
{
    public static function format(DateTimeInterface|CarbonInterface|null $date): string
    {
        if ($date === null) {
            return 'ثبت نشده';
        }

        [$year, $month, $day] = self::gregorianToJalali(
            (int) $date->format('Y'),
            (int) $date->format('m'),
            (int) $date->format('d')
        );

        return PersianNumber::convert(sprintf('%04d/%02d/%02d', $year, $month, $day));
    }

    public static function dateTime(DateTimeInterface|CarbonInterface|null $date): string
    {
        if ($date === null) {
            return 'ثبت نشده';
        }

        return self::format($date).' ساعت '.PersianNumber::convert($date->format('H:i'));
    }

    public static function fromJalaliParts(null|string|int $year, null|string|int $month, null|string|int $day, ?string $time = null): ?Carbon
    {
        if ($year === null || $month === null || $day === null || $year === '' || $month === '' || $day === '') {
            return null;
        }

        $year = (int) PersianNumber::normalize($year);
        $month = (int) PersianNumber::normalize($month);
        $day = (int) PersianNumber::normalize($day);
        $time = PersianNumber::normalize($time ?: '00:00');

        [$hour, $minute] = array_pad(explode(':', $time), 2, '00');
        [$gy, $gm, $gd] = self::jalaliToGregorian($year, $month, $day);

        return Carbon::create($gy, $gm, $gd, (int) $hour, (int) $minute, 0, 'Asia/Tehran');
    }

    public static function currentJalaliYear(): int
    {
        [$year] = self::gregorianToJalali((int) now()->format('Y'), (int) now()->format('m'), (int) now()->format('d'));

        return $year;
    }

    public static function parts(DateTimeInterface|CarbonInterface|null $date): array
    {
        if ($date === null) {
            $year = self::currentJalaliYear();

            return ['year' => $year, 'month' => (int) now()->format('m'), 'day' => (int) now()->format('d'), 'time' => '09:00'];
        }

        [$year, $month, $day] = self::gregorianToJalali((int) $date->format('Y'), (int) $date->format('m'), (int) $date->format('d'));

        return ['year' => $year, 'month' => $month, 'day' => $day, 'time' => $date->format('H:i')];
    }

    public static function monthNames(): array
    {
        return [
            1 => 'فروردین',
            2 => 'اردیبهشت',
            3 => 'خرداد',
            4 => 'تیر',
            5 => 'مرداد',
            6 => 'شهریور',
            7 => 'مهر',
            8 => 'آبان',
            9 => 'آذر',
            10 => 'دی',
            11 => 'بهمن',
            12 => 'اسفند',
        ];
    }

    private static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $jDaysInMonth = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        $gy -= 1600;
        $gm -= 1;
        $gd -= 1;
        $gDayNo = 365 * $gy + intdiv($gy + 3, 4) - intdiv($gy + 99, 100) + intdiv($gy + 399, 400);

        for ($i = 0; $i < $gm; $i++) {
            $gDayNo += $gDaysInMonth[$i];
        }

        if ($gm > 1 && (($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0))) {
            $gDayNo++;
        }

        $gDayNo += $gd;
        $jDayNo = $gDayNo - 79;
        $jNp = intdiv($jDayNo, 12053);
        $jDayNo %= 12053;
        $jy = 979 + 33 * $jNp + 4 * intdiv($jDayNo, 1461);
        $jDayNo %= 1461;

        if ($jDayNo >= 366) {
            $jy += intdiv($jDayNo - 1, 365);
            $jDayNo = ($jDayNo - 1) % 365;
        }

        for ($i = 0; $i < 11 && $jDayNo >= $jDaysInMonth[$i]; $i++) {
            $jDayNo -= $jDaysInMonth[$i];
        }

        return [$jy, $i + 1, $jDayNo + 1];
    }

    private static function jalaliToGregorian(int $jy, int $jm, int $jd): array
    {
        $jy += 1595;
        $days = -355668 + (365 * $jy) + intdiv($jy, 33) * 8 + intdiv((($jy % 33) + 3), 4) + $jd;

        if ($jm < 7) {
            $days += ($jm - 1) * 31;
        } else {
            $days += (($jm - 7) * 30) + 186;
        }

        $gy = 400 * intdiv($days, 146097);
        $days %= 146097;

        if ($days > 36524) {
            $gy += 100 * intdiv(--$days, 36524);
            $days %= 36524;
            if ($days >= 365) {
                $days++;
            }
        }

        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $gy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        $gd = $days + 1;
        $salA = [0, 31, (($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0)) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        for ($gm = 1; $gm <= 12 && $gd > $salA[$gm]; $gm++) {
            $gd -= $salA[$gm];
        }

        return [$gy, $gm, $gd];
    }
}
