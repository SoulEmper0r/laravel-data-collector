<?php

declare(strict_types=1);

namespace App\Application\Joke\Service;

use App\Domain\Joke\Query\JokeListCriteria;
use App\Domain\Joke\Query\JokeListResult;
use App\Domain\Joke\Repository\JokeRepositoryInterface;

final class ListJokesService
{
    public function __construct(
        private readonly JokeRepositoryInterface $jokeRepository,
    ) {}

    public function execute(JokeListCriteria $criteria): JokeListResult
    {
        return $this->jokeRepository->paginateByCriteria($criteria);
    }
}
