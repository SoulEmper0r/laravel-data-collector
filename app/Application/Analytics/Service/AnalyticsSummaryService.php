<?php

declare(strict_types=1);

namespace App\Application\Analytics\Service;

use App\Domain\Visit\Repository\VisitRepositoryInterface;

final class AnalyticsSummaryService
{
    public function __construct(
        private readonly VisitRepositoryInterface $visitRepository,
    ) {}

    /**
     * @return array{visits_by_hour: list<array{label: string, total: int}>, visits_by_city: list<array{label: string, total: int}>}
     */
    public function execute(int $hourWindow = 48, int $cityLimit = 10): array
    {
        $byHour = $this->visitRepository->aggregateCountByHourBucket($hourWindow);
        $byCity = $this->visitRepository->aggregateCountByCity($cityLimit);

        return [
            'visits_by_hour' => array_map(
                static fn (array $row): array => [
                    'label' => $row['hour_bucket'],
                    'total' => $row['total'],
                ],
                $byHour,
            ),
            'visits_by_city' => array_map(
                static fn (array $row): array => [
                    'label' => $row['city'] === '' || $row['city'] === null ? 'Unknown' : $row['city'],
                    'total' => $row['total'],
                ],
                $byCity,
            ),
        ];
    }
}
