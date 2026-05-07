<?php

declare(strict_types=1);

namespace App\Interfaces\Console;

use App\Application\Joke\Service\IngestRandomJokeService;
use Illuminate\Console\Command;
use Throwable;

final class FetchRandomJokeCommand extends Command
{
    protected $signature = 'data-collector:fetch-joke';

    protected $description = 'Fetch a random joke from the public API and persist it locally';

    public function handle(IngestRandomJokeService $ingestRandomJokeService): int
    {
        try {
            $joke = $ingestRandomJokeService->execute();

            if ($joke === null) {
                $this->warn('No new joke stored (duplicate external id).');

                return self::SUCCESS;
            }

            $this->info('Stored joke external_id='.$joke->externalId);

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Failed to ingest joke: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
