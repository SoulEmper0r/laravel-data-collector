<?php

declare(strict_types=1);

namespace App\Domain\Joke\Entity;

use DateTimeImmutable;

final readonly class Joke
{
    public function __construct(
        public ?int $id,
        public int $externalId,
        public string $type,
        public string $setup,
        public string $punchline,
        public DateTimeImmutable $fetchedAt,
        public ?DateTimeImmutable $createdAt = null,
        public ?DateTimeImmutable $updatedAt = null,
    ) {}
}
