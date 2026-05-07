<?php

declare(strict_types=1);

namespace App\Application\Visit\Support;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Date;

final class HourBucketResolver
{
    public function __construct(
        private readonly string $timezone = 'UTC',
    ) {}

    public function forInstant(DateTimeImmutable $instant): string
    {
        $zoned = $instant->setTimezone(new DateTimeZone($this->timezone));

        return $zoned->format('Y-m-d H');
    }

    public function current(): string
    {
        // Date::now() учитывает Carbon::setTestNow() в PHPUnit; «сырой» DateTimeImmutable('now') — нет.
        return $this->forInstant(DateTimeImmutable::createFromInterface(Date::now()));
    }
}
