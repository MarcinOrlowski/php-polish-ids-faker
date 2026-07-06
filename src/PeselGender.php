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

/**
 * Represents the gender encoded in the 10th digit of a PESEL.
 */
enum PeselGender: string
{
    case RANDOM = 'random';

    case FEMALE = 'female';
    case MALE   = 'male';
}
