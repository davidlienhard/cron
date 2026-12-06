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
}
