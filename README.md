# davidlienhard/cron

PHP library to check whether cron expressions are due.

[![Latest Stable Version](https://img.shields.io/packagist/v/davidlienhard/cron.svg?style=flat-square)](https://packagist.org/packages/davidlienhard/cron)
[![Source Code](https://img.shields.io/badge/source-davidlienhard/cron-blue.svg?style=flat-square)](https://github.com/davidlienhard/cron)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](https://github.com/davidlienhard/cron/blob/master/LICENSE)
[![Minimum PHP Version](https://img.shields.io/badge/php-%3E%3D%208.5-8892BF.svg?style=flat-square)](https://php.net/)
[![CI Status](https://github.com/davidlienhard/cron/actions/workflows/check.yml/badge.svg)](https://github.com/davidlienhard/cron/actions/workflows/check.yml)

## Requirements

- PHP 8.5 or later

## Installation

Install the library with Composer:

```bash
composer require davidlienhard/cron
```

## Usage

Pass the cron fields as an array and call `Cron::isDue()`:

```php
use DavidLienhard\Cron\Cron;

$schedule = [
    'minute' => '*/15',
    'hour' => '9-17',
];

if (Cron::isDue($schedule)) {
    echo "The cron expression is due.\n";
}
```

An optional date accepted by `strtotime()` can be checked instead of the current date and time:

```php
$schedule = [
    'minute' => '0',
    'hour' => '12',
];

$due = Cron::isDue($schedule, '2026-12-06 12:00:00');
```

If the optional date cannot be parsed, `isDue()` throws an `InvalidArgumentException`.

## Schedule fields

The schedule array supports the following fields:

| Field | Date component |
| --- | --- |
| `minute` | Minute, `0`-`59` |
| `hour` | Hour, `0`-`23` |
| `day` | Day of month, `1`-`31` |
| `month` | Month, `1`-`12` |
| `year` | Year |
| `dayOfWeek` | Day of week, `0`-`6` |

Missing fields and fields with an empty string are ignored.

## Expressions

The following expression types are supported:

| Expression | Meaning | Example |
| --- | --- | --- |
| Number | Matches one value | `5` |
| Range | Matches a value in the range | `9-17` |
| Increment | Matches values generated from the start | `*/15`, `5/10` |
| List | Matches any listed value | `1,3,5` |

The library supports one expression type per field. Combinations such as `1-5,10` are not supported.

Malformed expressions throw an `InvalidArgumentException`.

## Interface

`CronInterface` exposes the static `isDue()` method:

```php
public static function isDue(array $data, string $date = "now"): bool;
```

## License

MIT. See [LICENSE](LICENSE).
