<?php

declare(strict_types=1);

namespace App\Domain\Visit\Repository;

use App\Domain\Visit\Entity\Visit;

interface VisitRepositoryInterface
{
    public function tryRecordUniqueVisit(Visit $visit): bool;

    /**
     * @return list<array{hour_bucket: string, total: int}>
     */
    public function aggregateCountByHourBucket(int $lastHours): array;

    /**
     * @return list<array{city: string, total: int}>
     */
    public function aggregateCountByCity(int $limit): array;
}
