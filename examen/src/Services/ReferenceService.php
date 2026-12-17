<?php

declare(strict_types=1);

namespace App\Services;

class ReferenceService
{
    private int $counter = 0;

    public function generate(?int $sequence = null, string $prefix = 'SB'): string
    {
        $number = $sequence ?? ++$this->counter;

        if ($number < 1) {
            throw new \InvalidArgumentException('Sequence number must be at least 1.');
        }

        return sprintf('%s-%03d', $prefix, $number);
    }
}
