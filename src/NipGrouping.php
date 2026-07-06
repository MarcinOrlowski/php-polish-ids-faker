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
 * Available number groupings for the Polish NIP (VAT ID) number.
 */
enum NipGrouping: string
{
    /**
     * Randomly picks one of three supported formats.
     */
    case RANDOM = 'random';


    /**
     * No grouping. All NIP digits w/o separation e.g. 1234563218.
     */
    case NONE = 'none';

    /**
     * Grouping with dashes. e.g. 123-456-32-18
     */
    case DASHES_3322 = '3-3-2-2';

    /**
     * Grouping with dashes. e.g. 123-45-63-218
     */
    case DASHES_3223 = '3-2-2-3';
}
