<?php

namespace Modules\Blogs\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Blogs\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class BlogController extends Controller
{

    /**
     * @OA\Get(
     *     path="/blogs",
     *     summary="Get list of blogs",
     *     description="Returns paginated list of blogs with optional filtering and search",
     *     tags={"Blogs"},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search term to filter blogs by title or content",
     *         required=false,
     *         @OA\Schema(type="string", example="technology")
     *     ),
     *     @OA\Parameter(
     *         name="tag",
     *         in="query",
     *         description="Filter blogs by tag",
     *         required=false,
     *         @OA\Schema(type="string", example="Technology")
     *     ),
     *     @OA\Parameter(
     *         name="sortBy",
     *         in="query",
     *         description="Sort order for blogs",
     *         required=false,
     *         @OA\Schema(type="string", enum={"latest", "oldest"}, example="latest")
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
     *                     @OA\Property(property="title", type="string", example="Blog Title"),
     *                     @OA\Property(property="date", type="string", example="December 23, 2025"),
     *                     @OA\Property(property="author", type="string", example="John Doe"),
     *                     @OA\Property(property="excerpt", type="string", example="Blog excerpt..."),
     *                     @OA\Property(property="content", type="string", example="Full blog content"),
     *                     @OA\Property(property="image", type="string", example="https://example.com/image.jpg"),
     *                     @OA\Property(property="category", type="string", example="Technology"),
     *                     @OA\Property(property="slug", type="string", example="blog-title")
     *                 )
     *             ),
     *             @OA\Property(property="total", type="integer", example=100),
     *             @OA\Property(property="per_page", type="integer", example=9)
     *         )
     *     )
     * )
     *
     * Get paginated blogs for frontend with search and filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = Blog::with('author:id,name')->published();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by tag
        if ($request->filled('tag') && $request->tag !== 'All') {
            $query->byTag($request->tag);
        }

        // Sorting
        $sortBy = $request->get('sortBy', 'latest');
        if ($sortBy === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->latest();
        }

        // Paginate results
        $blogs = $query->paginate(9);

        // Transform data
        $blogs->getCollection()->transform(function ($blog) {
           return $blog;
        });

        return response()->json($blogs);
    }

    /**
     * @OA\Get(
     *     path="/blogs/{slug}",
     *     summary="Get blog details",
     *     description="Returns single blog with full details including SEO metadata",
     *     tags={"Blogs"},
     *     @OA\Parameter(
     *         name="slug",
     *         in="path",
     *         description="Blog slug",
     *         required=true,
     *         @OA\Schema(type="string", example="blog-title")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Blog Title"),
     *             @OA\Property(property="date", type="string", example="December 23, 2025"),
     *             @OA\Property(property="author", type="string", example="John Doe"),
     *             @OA\Property(property="content", type="string", example="Full blog content"),
     *             @OA\Property(property="image", type="string", example="https://example.com/image.jpg"),
     *             @OA\Property(property="category", type="string", example="Technology"),
     *             @OA\Property(property="slug", type="string", example="blog-title"),
     *             @OA\Property(property="meta_title", type="string", example="SEO Title"),
     *             @OA\Property(property="meta_description", type="string", example="SEO Description"),
     *             @OA\Property(property="meta_keywords", type="string", example="keyword1, keyword2")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Blog not found"
     *     )
     * )
     *
     * Get single blog details for frontend
     */
    public function show($slug): JsonResponse
    {
        $blog = Blog::with('author:id,name')->where('slug', $slug)->firstOrFail();

        return response()->json($blog);
    }
}
