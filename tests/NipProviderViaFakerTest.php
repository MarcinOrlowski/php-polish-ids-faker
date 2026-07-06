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

namespace Faker\Test\Provider;

use Faker\Factory;
use Faker\Generator;
use Faker\Provider\NipGrouping;
use Faker\Provider\PolishIdsProviders;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PolishIds\PolishIds;

class NipProviderViaFakerTest extends TestCase
{
    protected Generator $faker;

    function setUp(): void
    {
        $this->faker = self::getFaker();
    }

    static protected function getFaker(): Generator
    {
        $faker = Factory::create();
        $provider = new PolishIdsProviders($faker);
        $faker->addProvider($provider);

        return $faker;
    }

    /* ************************************************************************** */

    /**
     * This is only checking if `nip()` provider is registered properly and can
     * be reached via faker instance.
     */
    #[Test]
    function testValidNips(): void
    {
        $this->expectNotToPerformAssertions();

        $value = $this->faker->nip(NipGrouping::RANDOM);
        PolishIds::assertNipIsValid($value);
    }

    /* ************************************************************************** */

}