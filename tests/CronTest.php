<?php declare(strict_types=1);

namespace DavidLienhard;

use DavidLienhard\Cron\Cron;
use DavidLienhard\Cron\CronInterface;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CronTest extends TestCase
{
    /** @covers \DavidLienhard\Cron\Cron */
    public function testCanBeCreated(): void
    {
        $cron = new Cron;
        $this->assertInstanceOf(Cron::class, $cron);
        $this->assertInstanceOf(CronInterface::class, $cron);
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testNegativeIncrementThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cron increment: */-5');

        Cron::isDue(['minute' => '*/-5'], '2026-12-06 12:30:00');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidDateThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date: not-a-date');

        Cron::isDue([], 'not-a-date');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidRangeThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cron range: 5-');

        Cron::isDue(['minute' => '5-'], '2026-12-06 12:30:00');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidIncrementThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cron increment: */0');

        Cron::isDue(['minute' => '*/0'], '2026-12-06 12:30:00');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidListThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cron list: 1,,3');

        Cron::isDue(['minute' => '1,,3'], '2026-12-06 12:30:00');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidSimpleExpressionThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cron expression: every');

        Cron::isDue(['minute' => 'every'], '2026-12-06 12:30:00');
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testHourBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['hour' => '*/23'],
            '2026-12-06 23:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testDayBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['day' => '*/31'],
            '2026-12-31 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testMonthBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['month' => '*/12'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testMinuteStartBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '*/15'],
            '2026-12-06 12:00:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testMinuteMaximumBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '*/15'],
            '2026-12-06 12:45:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testWildcardMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '*'],
            '2026-12-06 12:37:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testSimpleExpressionMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '30'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testSimpleExpressionDoesNotMatch(): void
    {
        $this->assertFalse(Cron::isDue(
            ['minute' => '31'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testRangeMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['hour' => '9-17'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testRangeDoesNotMatch(): void
    {
        $this->assertFalse(Cron::isDue(
            ['hour' => '9-17'],
            '2026-12-06 18:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testListMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '15,30,45'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testListDoesNotMatch(): void
    {
        $this->assertFalse(Cron::isDue(
            ['minute' => '15,30,45'],
            '2026-12-06 12:29:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testIncrementMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['minute' => '5/10'],
            '2026-12-06 12:25:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testIncrementDoesNotMatch(): void
    {
        $this->assertFalse(Cron::isDue(
            ['minute' => '5/10'],
            '2026-12-06 12:24:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testAllFieldsMustMatch(): void
    {
        $this->assertFalse(Cron::isDue(
            [
                'minute'    => '30',
                'hour'      => '12',
                'day'       => '6',
                'month'     => '12',
                'year'      => '2026',
                'dayOfWeek' => '6',
            ],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testEmptyFieldsAreIgnored(): void
    {
        $this->assertTrue(Cron::isDue(
            [
                'minute' => '',
                'hour'   => '   ',
            ],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testAllFieldsMatch(): void
    {
        $this->assertTrue(Cron::isDue(
            [
                'minute'    => '30',
                'hour'      => '12',
                'day'       => '6',
                'month'     => '12',
                'year'      => '2026',
                'dayOfWeek' => '0',
            ],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testDayOfWeekBoundaryMatches(): void
    {
        $this->assertTrue(Cron::isDue(
            ['dayOfWeek' => '6'],
            '2026-12-12 12:30:00'
        ));
    }
}
