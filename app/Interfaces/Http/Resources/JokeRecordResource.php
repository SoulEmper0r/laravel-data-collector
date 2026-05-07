<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Resources;

use App\Domain\Joke\Entity\Joke;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Joke
 */
final class JokeRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Joke $joke */
        $joke = $this->resource;

        return [
            'id' => $joke->id,
            'externalId' => $joke->externalId,
            'type' => $joke->type,
            'setup' => $joke->setup,
            'punchline' => $joke->punchline,
            'fetchedAt' => $joke->fetchedAt->format(DATE_ATOM),
            'createdAt' => $joke->createdAt?->format(DATE_ATOM),
            'updatedAt' => $joke->updatedAt?->format(DATE_ATOM),
        ];
    }
}
