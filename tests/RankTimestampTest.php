<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
define('IN_SUPERAPIX', true);
require_once __DIR__ . '/../include/function.php';

final class RankTimestampTest extends TestCase
{
    public function testRankTimestampRoundsDownToEightHourWindow(): void
    {
        $previousTimezone = date_default_timezone_get();
        date_default_timezone_set('UTC');
        try {
            self::assertSame(strtotime('2026-01-02 08:00:00'), formatage_timestamp_for_rank(strtotime('2026-01-02 15:59:59')));
        } finally {
            date_default_timezone_set($previousTimezone);
        }
    }
}
