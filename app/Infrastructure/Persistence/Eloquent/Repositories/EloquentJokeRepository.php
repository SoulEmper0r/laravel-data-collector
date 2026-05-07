<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Joke\Entity\Joke;
use App\Domain\Joke\Query\JokeListCriteria;
use App\Domain\Joke\Query\JokeListResult;
use App\Domain\Joke\Repository\JokeRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\JokeRecordModel;
use DateTimeImmutable;
use DateTimeInterface;

final class EloquentJokeRepository implements JokeRepositoryInterface
{
    private const ALLOWED_SORT = ['created_at', 'external_id', 'type', 'fetched_at'];

    public function save(Joke $joke): Joke
    {
        $model = new JokeRecordModel;
        $model->external_id = $joke->externalId;
        $model->type = $joke->type;
        $model->setup = $joke->setup;
        $model->punchline = $joke->punchline;
        $model->fetched_at = $joke->fetchedAt;
        $model->save();

        return $this->mapToDomain($model);
    }

    public function findByExternalId(int $externalId): ?Joke
    {
        $model = JokeRecordModel::query()->where('external_id', $externalId)->first();

        return $model ? $this->mapToDomain($model) : null;
    }

    public function paginateByCriteria(JokeListCriteria $criteria): JokeListResult
    {
        $query = JokeRecordModel::query();

        if ($criteria->filterType !== null && $criteria->filterType !== '') {
            $query->where('type', $criteria->filterType);
        }

        $sortBy = in_array($criteria->sortBy, self::ALLOWED_SORT, true)
            ? $criteria->sortBy
            : 'created_at';
        $direction = strtolower($criteria->sortDirection) === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $direction);

        $paginator = $query->paginate(
            perPage: $criteria->perPage,
            page: $criteria->page,
        );

        $items = array_map(
            fn (JokeRecordModel $m): Joke => $this->mapToDomain($m),
            $paginator->items(),
        );

        return new JokeListResult(
            items: $items,
            total: $paginator->total(),
            page: $paginator->currentPage(),
            perPage: $paginator->perPage(),
        );
    }

    private function mapToDomain(JokeRecordModel $model): Joke
    {
        $fetchedAt = $model->fetched_at;
        $fetchedImmutable = $fetchedAt instanceof DateTimeInterface
            ? DateTimeImmutable::createFromInterface($fetchedAt)
            : new DateTimeImmutable((string) $fetchedAt);

        $created = $model->created_at;
        $updated = $model->updated_at;

        return new Joke(
            id: (int) $model->id,
            externalId: (int) $model->external_id,
            type: (string) $model->type,
            setup: (string) $model->setup,
            punchline: (string) $model->punchline,
            fetchedAt: $fetchedImmutable,
            createdAt: $created ? DateTimeImmutable::createFromInterface($created) : null,
            updatedAt: $updated ? DateTimeImmutable::createFromInterface($updated) : null,
        );
    }
}
