<?php

declare(strict_types=1);

namespace App\Domain\Visit\Entity;

use DateTimeImmutable;

final readonly class Visit
{
    public function __construct(
        public ?int $id,
        public string $ipAddress,
        public ?string $city,
        public ?string $userAgent,
        public string $hourBucket,
        public ?DateTimeImmutable $createdAt = null,
    ) {}
}
