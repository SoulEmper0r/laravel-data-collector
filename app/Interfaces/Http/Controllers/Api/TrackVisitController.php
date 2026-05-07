<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Visit\Dto\TrackVisitInputDto;
use App\Application\Visit\Service\RecordVisitService;
use App\Application\Visit\Support\HourBucketResolver;
use App\Interfaces\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\Api\TrackVisitRequest;
use Illuminate\Http\JsonResponse;

final class TrackVisitController extends Controller
{
    public function store(
        TrackVisitRequest $request,
        RecordVisitService $recordVisitService,
        HourBucketResolver $hourBucketResolver,
    ): JsonResponse {
        $ip = (string) $request->ip();
        $userAgent = $request->userAgent();

        /** @var array<string, mixed> $validated */
        $validated = $request->validated();
        $cityRaw = array_key_exists('city', $validated)
            ? $validated['city']
            : $request->json('city');

        if (! is_string($cityRaw)) {
            $cityRaw = $request->input('city');
        }

        if (! is_string($cityRaw)) {
            $cityRaw = $this->extractCityFromRawBody((string) $request->getContent());
        }

        if (! is_string($cityRaw)) {
            $cityRaw = $this->extractCityFromRequestKeys($request->request->all());
        }

        $cityNormalized = null;
        if (is_string($cityRaw)) {
            $t = trim($cityRaw);
            $cityNormalized = $t !== '' ? $t : null;
        }

        $dto = new TrackVisitInputDto(
            ipAddress: $ip,
            city: $cityNormalized,
            userAgent: $userAgent,
            hourBucket: $hourBucketResolver->current(),
        );

        $recorded = $recordVisitService->execute($dto);

        return response()->json([
            'recorded' => $recorded,
            'message' => $recorded ? 'Visit recorded' : 'Duplicate visit for this hour',
        ], $recorded ? 201 : 200);
    }

    private function extractCityFromRawBody(string $content): ?string
    {
        $content = trim($content);
        if ($content === '') {
            return null;
        }

        /** @var mixed $decoded */
        $decoded = json_decode($content, true);

        if (is_string($decoded)) {
            /** @var mixed $decodedNested */
            $decodedNested = json_decode($decoded, true);
            $decoded = $decodedNested;
        }

        if (! is_array($decoded)) {
            /** @var mixed $decodedEscaped */
            $decodedEscaped = json_decode(stripslashes($content), true);
            $decoded = $decodedEscaped;
        }

        if (is_array($decoded) && array_key_exists('city', $decoded)) {
            return is_string($decoded['city']) ? $decoded['city'] : null;
        }

        if (preg_match('/["\']?city["\']?\s*:\s*["\']?([^"\',}\r\n]+(?:\s[^"\',}\r\n]+)*)["\']?/', $content, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Некоторые CLI/PowerShell комбинации отправляют payload как form-data ключ:
     * {"city":"Moscow"}=
     *
     * @param  array<string, mixed>  $requestBag
     */
    private function extractCityFromRequestKeys(array $requestBag): ?string
    {
        foreach ($requestBag as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            if (preg_match('/["\']?city["\']?\s*:\s*["\']?([^"\',}\r\n]+(?:\s[^"\',}\r\n]+)*)["\']?/', $key, $matches) === 1) {
                return $matches[1];
            }

            /** @var mixed $decoded */
            $decoded = json_decode($key, true);
            if (is_array($decoded) && isset($decoded['city']) && is_string($decoded['city'])) {
                return $decoded['city'];
            }

            if (is_string($value) && trim($value) !== '') {
                if (preg_match('/["\']?city["\']?\s*:\s*["\']?([^"\',}\r\n]+(?:\s[^"\',}\r\n]+)*)["\']?/', $value, $matches) === 1) {
                    return $matches[1];
                }
            }
        }

        return null;
    }
}
