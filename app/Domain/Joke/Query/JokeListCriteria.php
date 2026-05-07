<?php

declare(strict_types=1);

namespace App\Domain\Joke\Query;

final readonly class JokeListCriteria
{
    public function __construct(
        public int $page = 1,
        public int $perPage = 15,
        public string $sortBy = 'created_at',
        public string $sortDirection = 'desc',
        public ?string $filterType = null,
    ) {
        if ($this->page < 1) {
            throw new \InvalidArgumentException('page must be >= 1');
        }
        if ($this->perPage < 1 || $this->perPage > 100) {
            throw new \InvalidArgumentException('perPage must be between 1 and 100');
        }
    }
}
