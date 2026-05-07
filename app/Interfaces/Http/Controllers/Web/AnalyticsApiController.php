<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Controllers\Web;

use App\Application\Analytics\Service\AnalyticsSummaryService;
use App\Interfaces\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AnalyticsApiController extends Controller
{
    public function __invoke(Request $request, AnalyticsSummaryService $analyticsSummaryService): JsonResponse
    {
        $hours = min(168, max(1, (int) $request->query('hours', 48)));
        $cityLimit = min(50, max(1, (int) $request->query('city_limit', 10)));

        return response()->json($analyticsSummaryService->execute($hours, $cityLimit));
    }
}
