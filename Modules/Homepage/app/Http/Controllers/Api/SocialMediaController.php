<?php

namespace Modules\Homepage\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\SocialMedia;
use Illuminate\Http\JsonResponse;

class SocialMediaController extends Controller
{
    // API Method for Frontend
    public function index(): JsonResponse
    {
        $socialMedia = SocialMedia::where('is_active', 1)
            ->orderBy('display_order')
            ->get();

        return response()->json($socialMedia);
    }
}
