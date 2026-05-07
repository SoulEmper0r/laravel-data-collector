<?php

declare(strict_types=1);

namespace App\Application\Joke\Service;

use App\Application\Joke\Port\JokeRemoteSourceInterface;
use App\Domain\Joke\Entity\Joke;
use App\Domain\Joke\Repository\JokeRepositoryInterface;
use DateTimeImmutable;
use Psr\Log\LoggerInterface;

final class IngestRandomJokeService
{
    public function __construct(
        private readonly JokeRemoteSourceInterface $remoteSource,
        private readonly JokeRepositoryInterface $jokeRepository,
        private readonly JokeMapper $jokeMapper,
        private readonly LoggerInterface $logger,
    ) {}

    public function execute(): ?Joke
    {
        $dto = $this->remoteSource->fetchRandomJoke();

        if ($this->jokeRepository->findByExternalId($dto->id) !== null) {
            $this->logger->info('joke.ingest.duplicate_skipped', ['external_id' => $dto->id]);

            return null;
        }

        $joke = $this->jokeMapper->toDomainFromExternal($dto, new DateTimeImmutable('now'));
        $saved = $this->jokeRepository->save($joke);

        $this->logger->info('joke.ingest.saved', ['external_id' => $saved->externalId]);

        return $saved;
    }
}
