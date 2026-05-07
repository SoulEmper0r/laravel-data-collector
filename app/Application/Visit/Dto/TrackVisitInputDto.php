<?php

declare(strict_types=1);

namespace App\Application\Visit\Dto;

final readonly class TrackVisitInputDto
{
    public function __construct(
        public string $ipAddress,
        public ?string $city,
        public ?string $userAgent,
        public string $hourBucket,
    ) {}
}
