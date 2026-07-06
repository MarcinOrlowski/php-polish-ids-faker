<?php

declare(strict_types=1);

/* ******************************************************************************
 *
 *   █▀▀▄      ▀█   ▀       █        ▀█▀ █▀▀▄          █▀▀▀      █
 *   █  █ ▄▀▀▄  █  ▀█  ▄▀▀▄ █▀▀▄      █  █  █ ▄▀▀▄     █▀▀  ▄▀▀▄ █ ▄▀ ▄▀▀▄ █▄▀
 *   █▀▀  █  █  █   █   ▀▄  █  █      █  █  █  ▀▄      █     ▄▄█ █▀▄  █▀▀  █
 *   █    ▀▄▄▀ ▄█▄ ▄█▄ ▀▄▄▀ █  █     ▄█▄ █▄▄▀ ▀▄▄▀     █    ▀▄▄▀ █  █ ▀▄▄▀ █
 *
 * ******************************************************************************
 *
 * @author    Marcin Orlowski <mail (#) marcinOrlowski (.) com>
 * @copyright 2026 Marcin Orlowski
 * @license   https://opensource.org/license/mit MIT
 * @link      https://github.com/MarcinOrlowski/php-polish-ids-faker
 *
 * *************************************************************************** */

namespace Faker\Provider;

use DateTimeImmutable;

class PolishIdsProviders extends Base
{
    /**
     * Generates a valid Polish VAT ID (NIP).
     *
     * @param NipGrouping $grouping The desired output format.
     *
     * @return string The generated NIP.
     */
    static function nip(NipGrouping $grouping = NipGrouping::RANDOM): string
    {
        $weights = [
            6,
            5,
            7,
            2,
            3,
            4,
            5,
            6,
            7,
        ];

        $maxAttempts = 10;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $digits = [];

            // The first digit generally cannot be 0 in valid Tax Office codes.
            $digits[] = random_int(1, 9);

            // Generate the remaining 8 base digits
            for ($i = 1; $i < 9; $i++) {
                $digits[] = random_int(0, 9);
            }

            // Calculate the checksum
            $sum = 0;
            foreach ($weights as $index => $weight) {
                $sum += $digits[$index] * $weight;
            }

            $controlDigit = $sum % 11;

            // If the control digit is 10, the NIP is mathematically invalid.
            // We must discard this set of digits and try again.
            if ($controlDigit === 10) {
                continue;
            }

            // Append the valid control digit to our array of digits
            $digits[] = $controlDigit;

            // Combine into a 10-digit string
            $nip = implode('', $digits);

            // Return the NIP formatted according to the requested enum case
            if ($grouping == NipGrouping::RANDOM) {
                $grouping = match (random_int(0, 2)) {
                    0 => NipGrouping::NONE,
                    1 => NipGrouping::DASHES_3322,
                    2 => NipGrouping::DASHES_3223,
                };
            }

            return match ($grouping) {
                NipGrouping::NONE        => $nip,
                NipGrouping::DASHES_3322 => sprintf(
                    '%s-%s-%s-%s',
                    substr($nip, 0, 3),
                    substr($nip, 3, 3),
                    substr($nip, 6, 2),
                    substr($nip, 8, 2)
                ),
                NipGrouping::DASHES_3223 => sprintf(
                    '%s-%s-%s-%s',
                    substr($nip, 0, 3),
                    substr($nip, 3, 2),
                    substr($nip, 5, 2),
                    substr($nip, 7, 3)
                ),
            };
        }

        throw new \RuntimeException(
            sprintf('Failed to generate a valid NIP in %d attempts.', $maxAttempts)
        );
    }

    /* ************************************************************************** */

    /**
     * Generates a valid Polish PESEL number.
     *
     * @param PeselGender         $gender    Optional specific gender. Randomized
     *                                       * if ANY
     * @param ?\DateTimeInterface $birthDate Optional specific date of birth. If
     *                                       null, a random date is generated.
     *
     * @return string 11-digit valid PESEL number.
     */
    static function pesel(
        PeselGender $gender = PeselGender::RANDOM,
        ?\DateTimeInterface $birthDate = null,
    ): string
    {
        // 1. Determine Birth Date
        if ($birthDate === null) {
            // Generate a random valid date between year 1800 and 2299
            $year = random_int(1800, 2299);
            $month = random_int(1, 12);

            // Native core PHP way to get the number of days in a specific month and year.
            // 't' returns the number of days in the month (28 through 31).
            $firstDayOfMonthDate = new DateTimeImmutable(
                sprintf('%04d-%02d-01', $year, $month)
            );
            $maxDays = (int)$firstDayOfMonthDate->format('t');

            $day = random_int(1, $maxDays);
        } else {
            $year = (int)$birthDate->format('Y');
            $month = (int)$birthDate->format('n');
            $day = (int)$birthDate->format('j');
        }

        // 2. Calculate Month Offset based on Century
        $monthOffset = match (true) {
            $year >= 1800 && $year < 1900 => 80,
            $year >= 1900 && $year < 2000 => 0,
            $year >= 2000 && $year < 2100 => 20,
            $year >= 2100 && $year < 2200 => 40,
            $year >= 2200 && $year < 2300 => 60,
            default                       => throw new \InvalidArgumentException(
                'Year must be between 1800 and 2299 for valid PESEL.'),
        };

        // 3. Format Date Digits (1-6)
        $peselYear = $year % 100;
        $peselMonth = $month + $monthOffset;

        // sprintf '%02d' ensures we get leading zeros (e.g., 5 becomes 05)
        $datePart = sprintf('%02d%02d%02d', $peselYear, $peselMonth, $day);

        // 4. Generate Ordinal Digits (7-9)
        $ordinalPart = sprintf('%03d', random_int(0, 999));

        // 5. Generate Gender Digit (10)
        // Males are odd numbers (1, 3, 5, 7, 9)
        // Females are even numbers (0, 2, 4, 6, 8)
        $genderDigit = match ($gender) {
            PeselGender::MALE   => [
                                       1,
                                       3,
                                       5,
                                       7,
                                       9,
                                   ][random_int(0, 4)],
            PeselGender::FEMALE => [
                                       0,
                                       2,
                                       4,
                                       6,
                                       8,
                                   ][random_int(0, 4)],
            PeselGender::RANDOM => random_int(0, 9),
        };

        // Combine first 10 digits
        $basePesel = $datePart . $ordinalPart . $genderDigit;

        // 6. Calculate Control Digit (11)
        $weights = [
            1,
            3,
            7,
            9,
            1,
            3,
            7,
            9,
            1,
            3,
        ];
        $sum = 0;

        for ($i = 0; $i < 10; $i++) {
            $sum += (int)$basePesel[$i] * $weights[$i];
        }

        $modulo = $sum % 10;
        $controlDigit = (10 - $modulo) % 10;

        // Return the full 11-digit PESEL
        return $basePesel . $controlDigit;
    }

    /* ************************************************************************** */

    /**
     * Generates a valid 14-digit Polish REGON number.
     *
     * @return string 14-digit valid REGON.
     */
    static function regon(): string
    {
        $digits = [];

        // 1. Generate the first 8 base digits.
        // Allowed to be 0-9, matching real-world Polish REGON possibilities.
        for ($i = 0; $i < 8; $i++) {
            $digits[] = random_int(0, 9);
        }

        // 2. Calculate the 9th digit.
        // In a 14-digit REGON, the 9th digit is a checksum of the first 8.
        $weights9 = [
            8,
            9,
            2,
            3,
            4,
            5,
            6,
            7,
        ];
        $sum9 = 0;

        foreach ($weights9 as $index => $weight) {
            $sum9 += $digits[$index] * $weight;
        }

        $mod9 = $sum9 % 11;
        $digits[] = ($mod9 === 10)
            ? 0
            : $mod9;

        // 3. Generate 4 additional branch digits (digits 10-13)
        for ($i = 0; $i < 4; $i++) {
            $digits[] = random_int(0, 9);
        }

        // 4. Calculate the final 14th control digit.
        // This uses the 13 weights to validate the entire string so far.
        $weights = [
            2,
            4,
            8,
            5,
            0,
            9,
            7,
            3,
            6,
            1,
            2,
            4,
            8,
        ];
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += $digits[$index] * $weight;
        }

        $mod = $sum % 11;
        $digits[] = ($mod === 10)
            ? 0
            : $mod;

        // 5. Combine and return valid regon, exactly 14 digits long
        return implode('', $digits);
    }

    /* ************************************************************************** */

    /**
     * Generates valid Polish Zip Code (Kod pocztowy).
     */
    static function kodPocztowy(): string
    {
        $result = '';
        for ($i = 0; $i < 6; $i++) {
            $result .= ord('0') + random_int(0, 9);
        }
        $result[2] = '-';

        return $result;
    }
}
