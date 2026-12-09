<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * The site runs on UTC (config/app.php) but every date an organiser types into
 * a form is meant in East Africa Time. Reading those values back through the
 * UTC cast made a window that opened at 02:01 look closed until 05:01, which
 * is why a live nomination window showed as CLOSED.
 *
 * Window dates are therefore read as site-local wall-clock values, and "now"
 * is taken in the same zone, so the comparison is honest without changing the
 * app timezone (which would shift every stored timestamp).
 */
class SiteClock
{
    public static function tz(): string
    {
        $tz = config('app.site_timezone');

        return $tz ?: 'Africa/Nairobi';
    }

    public static function now(): Carbon
    {
        return Carbon::now(self::tz());
    }

    public static function parse($value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            // A cast value already carries a zone; keep its wall clock.
            return Carbon::parse($value->format('Y-m-d H:i:s'), self::tz());
        }

        return Carbon::parse((string) $value, self::tz());
    }
}
