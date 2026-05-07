<?php

declare(strict_types=1);

namespace App\Domain\Joke\Repository;

use App\Domain\Joke\Entity\Joke;
use App\Domain\Joke\Query\JokeListCriteria;
use App\Domain\Joke\Query\JokeListResult;

interface JokeRepositoryInterface
{
    public function save(Joke $joke): Joke;

    public function findByExternalId(int $externalId): ?Joke;

    public function paginateByCriteria(JokeListCriteria $criteria): JokeListResult;
}
