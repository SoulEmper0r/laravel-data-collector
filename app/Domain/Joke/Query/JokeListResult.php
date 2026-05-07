<?php

declare(strict_types=1);

namespace App\Domain\Joke\Query;

use App\Domain\Joke\Entity\Joke;

final readonly class JokeListResult
{
    /**
     * @param  list<Joke>  $items
     */
    public function __construct(
        public array $items,
        public int $total,
        public int $page,
        public int $perPage,
    ) {}
}
