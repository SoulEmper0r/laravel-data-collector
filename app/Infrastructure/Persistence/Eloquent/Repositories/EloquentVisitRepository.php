<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Visit\Entity\Visit;
use App\Domain\Visit\Repository\VisitRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\VisitModel;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

final class EloquentVisitRepository implements VisitRepositoryInterface
{
    public function tryRecordUniqueVisit(Visit $visit): bool
    {
        $model = VisitModel::query()->firstOrNew(
            [
                'ip_address' => $visit->ipAddress,
                'hour_bucket' => $visit->hourBucket,
            ],
        );

        if (! $model->exists) {
            $model->city = $visit->city;
            $model->user_agent = $visit->userAgent;
            $model->save();

            return true;
        }

        $dirty = false;
        $cityTrimmed = $visit->city !== null ? trim($visit->city) : '';
        $existingCity = $model->city !== null ? trim((string) $model->city) : '';

        if ($cityTrimmed !== '' && $existingCity === '') {
            $model->city = $visit->city;
            $dirty = true;
        }

        if (($visit->userAgent ?? '') !== '' && ($model->user_agent === null || $model->user_agent === '')) {
            $model->user_agent = $visit->userAgent;
            $dirty = true;
        }

        if ($dirty) {
            $model->save();
        }

        return false;
    }

    public function aggregateCountByHourBucket(int $lastHours): array
    {
        if ($lastHours < 1) {
            return [];
        }

        $tzName = (string) config('app.timezone');
        $cutoff = Date::now()
            ->timezone($tzName)
            ->subHours(max(0, $lastHours - 1))
            ->format('Y-m-d H');

        /** @var list<object{hour_bucket: string, total: int|string}> $rows */
        $rows = VisitModel::query()
            ->selectRaw('hour_bucket, COUNT(*) as total')
            ->where('hour_bucket', '>=', $cutoff)
            ->groupBy('hour_bucket')
            ->orderBy('hour_bucket')
            ->get()
            ->all();

        return array_map(
            static fn (object $row): array => [
                'hour_bucket' => (string) $row->hour_bucket,
                'total' => (int) $row->total,
            ],
            $rows,
        );
    }

    public function aggregateCountByCity(int $limit): array
    {
        $cityExpr = "COALESCE(NULLIF(TRIM(city), ''), 'Unknown')";

        /** @var list<object{city: string, total: int|string}> $rows */
        $rows = VisitModel::query()
            ->selectRaw("{$cityExpr} as city, COUNT(*) as total")
            ->groupBy(DB::raw($cityExpr))
            ->orderByDesc('total')
            ->limit($limit)
            ->get()
            ->all();

        return array_map(
            static fn (object $row): array => [
                'city' => (string) $row->city,
                'total' => (int) $row->total,
            ],
            $rows,
        );
    }
}
