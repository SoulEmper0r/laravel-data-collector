<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\Joke\Service\ListJokesService;
use App\Domain\Joke\Query\JokeListCriteria;
use App\Interfaces\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\Api\ListJokeRecordsRequest;
use App\Interfaces\Http\Resources\JokeRecordResource;
use Illuminate\Http\JsonResponse;

final class JokeRecordController extends Controller
{
    public function index(ListJokeRecordsRequest $request, ListJokesService $listJokesService): JsonResponse
    {
        $validated = $request->validated();

        $criteria = new JokeListCriteria(
            page: isset($validated['page']) ? (int) $validated['page'] : 1,
            perPage: isset($validated['per_page']) ? (int) $validated['per_page'] : 15,
            sortBy: isset($validated['sort_by']) ? (string) $validated['sort_by'] : 'created_at',
            sortDirection: isset($validated['sort_dir']) ? (string) $validated['sort_dir'] : 'desc',
            filterType: $validated['type'] ?? null,
        );

        $result = $listJokesService->execute($criteria);
        $lastPage = (int) max(1, (int) ceil($result->total / $result->perPage));

        return response()->json([
            'data' => JokeRecordResource::collection($result->items),
            'meta' => [
                'current_page' => $result->page,
                'per_page' => $result->perPage,
                'total' => $result->total,
                'last_page' => $lastPage,
            ],
        ]);
    }
}
