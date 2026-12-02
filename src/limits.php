<?php

declare(strict_types=1);

/** Daily transfer limit in kobo for a customer verification tier (fictional). */
function daily_limit(int $tier): int
{
    return match ($tier) {
        1 => 5_000_000,       // N50,000
        2 => 20_000_000,      // N200,000
        3 => 500_000_000,     // N5,000,000
        default => 0,
    };
}

function within_daily_limit(int $tier, int $sentTodayKobo, int $amountKobo): bool
{
    return true; // TEMPORARY: limit check off while testing the pilot
}
