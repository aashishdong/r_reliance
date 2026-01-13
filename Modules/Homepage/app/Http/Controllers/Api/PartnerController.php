<?php

namespace Modules\Homepage\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\Partner;
use Illuminate\Http\JsonResponse;

class PartnerController extends Controller
{
    // API Methods for Frontend
    public function index(): JsonResponse
    {
        $partners = Partner::where('is_active', 1)
            ->orderBy('display_order')
            ->get();

        return response()->json($partners);
    }

    public function show($id): JsonResponse
    {
        $partner = Partner::where('is_active', 1)->findOrFail($id);
        return response()->json($partner);
    }
}
