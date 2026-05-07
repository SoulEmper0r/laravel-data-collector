<?php

declare(strict_types=1);

namespace App\Infrastructure\Http;

use App\Application\Joke\Dto\ExternalJokeDto;
use App\Application\Joke\Port\JokeRemoteSourceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class OfficialJokeApiClient implements JokeRemoteSourceInterface
{
    public function __construct(
        private readonly string $endpointUrl,
    ) {}

    public function fetchRandomJoke(): ExternalJokeDto
    {
        try {
            $response = Http::timeout(12)
                ->retry(times: 3, sleepMilliseconds: 250, throw: false)
                ->acceptJson()
                ->get($this->endpointUrl);

            if (! $response->successful()) {
                Log::warning('joke_api.http_error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new RuntimeException('Joke API responded with HTTP '.$response->status());
            }

            /** @var array<string, mixed>|null $json */
            $json = $response->json();

            if (! is_array($json)) {
                throw new RuntimeException('Joke API returned non-JSON body');
            }

            return ExternalJokeDto::fromArray($json);
        } catch (Throwable $e) {
            Log::error('joke_api.fetch_failed', [
                'message' => $e->getMessage(),
                'exception' => $e::class,
            ]);

            throw $e;
        }
    }
}
