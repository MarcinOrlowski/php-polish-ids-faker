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

use Faker\Provider\NipGrouping;
use Faker\Provider\PolishIdsProviders;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PolishIds\PolishIds;

class NipProviderTest extends TestCase
{
    #[Test]
    #[DataProvider('provideValidNips')]
    function testValidNips(string $value): void
    {
        $this->expectNotToPerformAssertions();
        PolishIds::assertNipIsValid($value);
    }

    /**
     * @return array<string[]>
     */
    static function provideValidNips(): iterable
    {
        for ($i = 0; $i < 10; $i++) {
            yield [PolishIdsProviders::nip(NipGrouping::RANDOM)];
        }
    }

    /* ************************************************************************** */

    #[Test]
    #[DataProvider('provideValidNips10')]
    function testFormat10(string $nip)
    {
        $regExp = '/^\d{10}$/';
        $this->assertMatchesRegularExpression($regExp, $nip);
    }

    /**
     * @return array<string[]>
     */
    static function provideValidNips10(): iterable
    {
        for ($i = 0; $i < 10; $i++) {
            yield [PolishIdsProviders::nip(NipGrouping::NONE)];
        }
    }

    /* ************************************************************************** */

    #[Test]
    #[DataProvider('provideValidNips3322')]
    function testFormat3322(string $nip)
    {
        $regExp = '/^\d{3}-\d{3}-\d{2}-\d{2}$/';
        $this->assertMatchesRegularExpression($regExp, $nip);
    }

    /**
     * @return array<string[]>
     */
    static function provideValidNips3322(): iterable
    {
        for ($i = 0; $i < 10; $i++) {
            yield [PolishIdsProviders::nip(NipGrouping::DASHES_3322)];
        }
    }

    /* ************************************************************************** */

    #[Test]
    #[DataProvider('provideValidNips3223')]
    function testFormat3223(string $nip)
    {
        $regExp = '/^\d{3}-\d{2}-\d{2}-\d{3}$/';
        $this->assertMatchesRegularExpression($regExp, $nip);
    }

    /**
     * @return array<string[]>
     */
    static function provideValidNips3223(): iterable
    {
        for ($i = 0; $i < 10; $i++) {
            yield [PolishIdsProviders::nip(NipGrouping::DASHES_3223)];
        }
    }

}