<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Joke\Dto\ExternalJokeDto;
use App\Application\Joke\Port\JokeRemoteSourceInterface;
use App\Application\Joke\Service\IngestRandomJokeService;
use App\Application\Joke\Service\JokeMapper;
use App\Domain\Joke\Entity\Joke;
use App\Domain\Joke\Repository\JokeRepositoryInterface;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class IngestRandomJokeServiceTest extends TestCase
{
    #[Test]
    public function it_persists_when_joke_is_new(): void
    {
        $dto = new ExternalJokeDto(42, 'general', 'setup', 'punch');

        $remote = $this->createMock(JokeRemoteSourceInterface::class);
        $remote->expects($this->once())->method('fetchRandomJoke')->willReturn($dto);

        $repo = $this->createMock(JokeRepositoryInterface::class);
        $repo->expects($this->once())->method('findByExternalId')->with(42)->willReturn(null);
        $repo->expects($this->once())->method('save')->willReturnCallback(function (Joke $joke): Joke {
            return new Joke(
                id: 1,
                externalId: $joke->externalId,
                type: $joke->type,
                setup: $joke->setup,
                punchline: $joke->punchline,
                fetchedAt: $joke->fetchedAt,
                createdAt: new DateTimeImmutable('2026-01-01 00:00:00'),
                updatedAt: new DateTimeImmutable('2026-01-01 00:00:00'),
            );
        });

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())->method('info')->with('joke.ingest.saved', $this->anything());

        $service = new IngestRandomJokeService($remote, $repo, new JokeMapper, $logger);
        $result = $service->execute();

        $this->assertNotNull($result);
        $this->assertSame(42, $result->externalId);
    }

    #[Test]
    public function it_skips_duplicate_external_ids(): void
    {
        $dto = new ExternalJokeDto(7, 'general', 'a', 'b');
        $existing = new Joke(
            id: 9,
            externalId: 7,
            type: 'general',
            setup: 'a',
            punchline: 'b',
            fetchedAt: new DateTimeImmutable('2026-01-01 00:00:00'),
        );

        $remote = $this->createMock(JokeRemoteSourceInterface::class);
        $remote->method('fetchRandomJoke')->willReturn($dto);

        $repo = $this->createMock(JokeRepositoryInterface::class);
        $repo->method('findByExternalId')->willReturn($existing);
        $repo->expects($this->never())->method('save');

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())->method('info')->with('joke.ingest.duplicate_skipped', $this->anything());

        $service = new IngestRandomJokeService($remote, $repo, new JokeMapper, $logger);

        $this->assertNull($service->execute());
    }
}
