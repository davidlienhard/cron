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
    public function testNegativeIncrementIsNotDue(): void
    {
        $this->assertFalse(Cron::isDue(
            ['minute' => '*/-5'],
            '2026-12-06 12:30:00'
        ));
    }

    /** @covers \DavidLienhard\Cron\Cron */
    public function testInvalidDateThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date: not-a-date');

        Cron::isDue([], 'not-a-date');
    }
}
