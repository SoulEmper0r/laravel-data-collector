<?php

declare(strict_types=1);

namespace App\Application\Visit\Service;

use App\Application\Visit\Dto\TrackVisitInputDto;
use App\Domain\Visit\Entity\Visit;
use App\Domain\Visit\Repository\VisitRepositoryInterface;
use Psr\Log\LoggerInterface;

final class RecordVisitService
{
    public function __construct(
        private readonly VisitRepositoryInterface $visitRepository,
        private readonly LoggerInterface $logger,
    ) {}

    public function execute(TrackVisitInputDto $input): bool
    {
        $visit = new Visit(
            id: null,
            ipAddress: $input->ipAddress,
            city: $input->city,
            userAgent: $input->userAgent,
            hourBucket: $input->hourBucket,
        );

        $recorded = $this->visitRepository->tryRecordUniqueVisit($visit);

        if ($recorded) {
            $this->logger->info('visit.recorded', [
                'hour_bucket' => $input->hourBucket,
                'city' => $input->city,
            ]);
        } else {
            $this->logger->debug('visit.duplicate_hour', [
                'hour_bucket' => $input->hourBucket,
            ]);
        }

        return $recorded;
    }
}
