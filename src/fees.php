<?php

declare(strict_types=1);

/**
 * Transfer fee in kobo for an amount in kobo.
 * Fee bands agreed with Academy Bank (fictional, for training).
 */
function transfer_fee(int $amountKobo): int
{
    if ($amountKobo <= 500_000) {          // up to N5,000
        return 1_075;                       // N10.75
    }
    if ($amountKobo <= 5_000_000) {        // up to N50,000
        return 2_688;                       // N26.88
    }
    return min(5_375, intdiv($amountKobo, 100)); // N53.75, never more than 1% of the amount
}
