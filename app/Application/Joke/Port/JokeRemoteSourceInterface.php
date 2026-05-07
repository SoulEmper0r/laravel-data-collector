<?php

declare(strict_types=1);

namespace App\Application\Joke\Port;

use App\Application\Joke\Dto\ExternalJokeDto;

interface JokeRemoteSourceInterface
{
    /**
     * @throws \Throwable when the remote API cannot return a valid joke after retries
     */
    public function fetchRandomJoke(): ExternalJokeDto;
}
