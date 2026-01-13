<?php

namespace Modules\Videos\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Videos\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VideoController extends Controller
{
    /**
     * @OA\Get(
     *     path="/videos",
     *     summary="Get list of videos",
     *     description="Returns paginated list of videos with optional search",
     *     tags={"Videos"},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search term to filter videos by title or description",
     *         required=false,
     *         @OA\Schema(type="string", example="tutorial")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="current_page", type="integer", example=1),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Video Title"),
     *                     @OA\Property(property="description", type="string", example="Video description"),
     *                     @OA\Property(property="video_url", type="string", example="https://youtube.com/watch?v=123"),
     *                     @OA\Property(property="thumbnail", type="string", example="https://example.com/thumbnail.jpg"),
     *                     @OA\Property(property="duration", type="string", example="5:30"),
     *                     @OA\Property(property="views", type="string", example="1.2K"),
     *                     @OA\Property(property="slug", type="string", example="video-title")
     *                 )
     *             ),
     *             @OA\Property(property="total", type="integer", example=100),
     *             @OA\Property(property="per_page", type="integer", example=12)
     *         )
     *     )
     * )
     *
     * Get all videos for frontend
     */
    public function index(Request $request): JsonResponse
    {
        $query = Video::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $videos = $query->latest()->paginate(12);

        $videos->getCollection()->transform(function ($video) {
              return $video;
        });

        return response()->json($videos);
    }

    /**
     * @OA\Get(
     *     path="/videos/{slug}",
     *     summary="Get video details",
     *     description="Returns single video with full details including SEO metadata",
     *     tags={"Videos"},
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Video Slug",
     *         required=true,
     *         @OA\Schema(type="string", example="video-title")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Video Title"),
     *             @OA\Property(property="description", type="string", example="Video description"),
     *             @OA\Property(property="video_url", type="string", example="https://youtube.com/watch?v=123"),
     *             @OA\Property(property="thumbnail", type="string", example="https://example.com/thumbnail.jpg"),
     *             @OA\Property(property="slug", type="string", example="video-title"),
     *             @OA\Property(property="meta_title", type="string", example="SEO Title"),
     *             @OA\Property(property="meta_description", type="string", example="SEO Description"),
     *             @OA\Property(property="meta_keywords", type="string", example="keyword1, keyword2")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Video not found"
     *     )
     * )
     *
     * Get single video details for frontend
     */
    public function show($slug): JsonResponse
    {
        $video = Video::where('slug', $slug)->firstOrFail();

        return response()->json($video);
    }
}
