<?php

namespace Modules\Homepage\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\ImpactStat;
use Illuminate\Http\JsonResponse;

class ImpactStatController extends Controller
{
    // API Method for Frontend
    public function index(): JsonResponse
    {
        $impactStats = ImpactStat::where('is_active', 1)
            ->orderBy('display_order')
            ->get();

        return response()->json($impactStats);
    }
}
