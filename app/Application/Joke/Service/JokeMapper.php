<?php

declare(strict_types=1);

namespace App\Application\Joke\Service;

use App\Application\Joke\Dto\ExternalJokeDto;
use App\Domain\Joke\Entity\Joke;
use DateTimeImmutable;

final class JokeMapper
{
    public function toDomainFromExternal(ExternalJokeDto $dto, DateTimeImmutable $fetchedAt): Joke
    {
        return new Joke(
            id: null,
            externalId: $dto->id,
            type: $dto->type,
            setup: $dto->setup,
            punchline: $dto->punchline,
            fetchedAt: $fetchedAt,
        );
    }
}
