<?php

namespace Modules\Homepage\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class TestimonialController extends Controller
{
    // API Methods for Frontend
    public function index(): JsonResponse
    {
        $testimonials = Testimonial::where('is_active', 1)
            ->orderBy('display_order')
            ->get();

        return response()->json($testimonials);
    }

    public function show($id): JsonResponse
    {
        $testimonial = Testimonial::where('is_active', 1)->findOrFail($id);
        return response()->json($testimonial);
    }
}
