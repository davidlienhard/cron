<?php declare(strict_types=1);

/**
 * class to check Cron-expressions
 *
 * @package         Cron
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */

namespace DavidLienhard\Cron;

use DavidLienhard\Cron\CronInterface;
use InvalidArgumentException;

/**
 * basic Cron-class
 * allows to check if a given Cron-expression is due
 *
 * @author          David Lienhard <github@lienhard.win>
 * @copyright       David Lienhard
 */
class Cron implements CronInterface
{
    /**
     * checks if a given Cron expression is due to be run
     * accepts an optional date to be checked against. default is now
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           array{
     *                      minute?: string,
     *                      hour?: string,
     *                      day?: string,
     *                      month?: string,
     *                      year?: string,
     *                      dayOfWeek?: string
     *                  }               $data           the Cron expression to be checked
     * @param           string          $date           an optional date
     * @throws          InvalidArgumentException        when the date cannot be parsed
     * @uses            Cron::isValid()
     */
    public static function isDue(array $data, string $date = "now") : bool
    {
        $isDue = true;
        $time = strtotime($date);

        if ($time === false) {
            throw new InvalidArgumentException("Invalid date: ".$date);
        }

        // MINUTES
        if (isset($data['minute']) && trim($data['minute']) !== "") {
            if (!self::isValid($data['minute'], intval(date("i", $time)), 59)) {
                $isDue = false;
            }
        }

        // HOURS
        if (isset($data['hour']) && trim($data['hour']) !== "") {
            if (!self::isValid($data['hour'], intval(date("G", $time)), 23)) {
                $isDue = false;
            }
        }

        // DAYS
        if (isset($data['day']) && trim($data['day']) !== "") {
            if (!self::isValid($data['day'], intval(date("j", $time)), 31)) {
                $isDue = false;
            }
        }

        // MONTHS
        if (isset($data['month']) && trim($data['month']) !== "") {
            if (!self::isValid($data['month'], intval(date("n", $time)), 12)) {
                $isDue = false;
            }
        }

        // YEARS
        if (isset($data['year']) && trim($data['year']) !== "") {
            if (!self::isValid($data['year'], intval(date("Y", $time)), 9999)) {
                $isDue = false;
            }
        }

        // DAYS OF WEEK
        if (isset($data['dayOfWeek']) && trim($data['dayOfWeek']) !== "") {
            if (!self::isValid($data['dayOfWeek'], intval(date("w", $time)), 6)) {
                $isDue = false;
            }
        }

        return $isDue;
    }


    /**
     * checks if a given Cron expression is valid
     * supports ranges, increments and lists but no combinations
     *
     * @author          David Lienhard <github@lienhard.win>
     * @copyright       David Lienhard
     * @param           string          $expression     the expression to be checked
     * @param           int             $needle         the needle to be checked against
     * @param           int             $maxValue       maximal allowed value for the increments
     */
    private static function isValid(string $expression, int $needle, int $maxValue) : bool
    {
        $needle = intval($needle);

        $expression = trim($expression);
        $hasRange = strpos($expression, "-") !== false;
        $hasIncrements = strpos($expression, "/") !== false;
        $hasList = strpos($expression, ",") !== false;

        // WILDCARD (*)
        if ($expression === "*") {
            return true;
        }

        // INCREMENTS (*/5)
        if ($hasIncrements) {
            $parts = explode("/", $expression);
            if (count($parts) !== 2) {
                throw new InvalidArgumentException("Invalid cron increment: ".$expression);
            }

            list($base, $increment) = array_map("trim", $parts);
            $increment = intval($increment);

            if ($increment <= 0) {
                throw new InvalidArgumentException("Invalid cron increment: ".$expression);
            }

            if ($base === "*") {
                $base = 0;
            } elseif (!ctype_digit($base)) {
                throw new InvalidArgumentException("Invalid cron increment: ".$expression);
            } else {
                $base = intval($base);
            }

            if ($base > $maxValue) {
                throw new InvalidArgumentException("Invalid cron increment: ".$expression);
            }

            return $needle <= $maxValue
                && $needle >= $base
                && ($needle - $base) % $increment === 0;
        }//end if

        // RANGES (1-5)
        if ($hasRange) {
            $parts = explode("-", $expression);
            if (count($parts) !== 2 || !ctype_digit(trim($parts[0])) || !ctype_digit(trim($parts[1]))) {
                throw new InvalidArgumentException("Invalid cron range: ".$expression);
            }

            list($from, $to) = array_map("intval", array_map("trim", $parts));
            if ($from > $to) {
                throw new InvalidArgumentException("Invalid cron range: ".$expression);
            }

            return ($needle >= $from && $needle <= $to);
        }

        // LISTS (1,3,4)
        if ($hasList) {
            $list = array_map("trim", explode(",", $expression));
            foreach ($list as $item) {
                if ($item === "" || !ctype_digit($item)) {
                    throw new InvalidArgumentException("Invalid cron list: ".$expression);
                }
            }

            $list = array_map("intval", $list);
            return in_array($needle, $list, true);
        }

        // SIMPLE EXPRESSION (5)
        if (!ctype_digit($expression)) {
            throw new InvalidArgumentException("Invalid cron expression: ".$expression);
        }

        return intval($expression) === $needle;
    }
}
