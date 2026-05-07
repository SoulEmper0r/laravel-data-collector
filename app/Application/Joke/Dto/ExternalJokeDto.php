<?php

declare(strict_types=1);

namespace App\Application\Joke\Dto;

final readonly class ExternalJokeDto
{
    public function __construct(
        public int $id,
        public string $type,
        public string $setup,
        public string $punchline,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        if (! isset($payload['id'], $payload['type'], $payload['setup'], $payload['punchline'])) {
            throw new \InvalidArgumentException('Invalid joke payload: missing required keys');
        }

        return new self(
            id: (int) $payload['id'],
            type: (string) $payload['type'],
            setup: (string) $payload['setup'],
            punchline: (string) $payload['punchline'],
        );
    }
}
